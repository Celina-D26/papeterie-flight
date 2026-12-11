<?php
// Accès à la table "utilisateurs".

class Utilisateur
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Cherche un utilisateur avec son e-mail (null s'il n'existe pas).
    public function parEmail($email)
    {
        $requete = $this->pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email');
        $requete->execute(['email' => strtolower(trim($email))]);
        return $requete->fetch() ?: null;
    }

    // Crée un compte. Le rôle est toujours "utilisateur".
    // Retourne false si l'e-mail existe déjà.
    public function creer($nom, $email, $motDePasse)
    {
        if ($this->parEmail($email) !== null) {
            return false;
        }

        $requete = $this->pdo->prepare(
            "INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role)
             VALUES (:nom, :email, :hash, 'utilisateur')"
        );
        return $requete->execute([
            'nom' => trim($nom),
            'email' => strtolower(trim($email)),
            'hash' => password_hash($motDePasse, PASSWORD_DEFAULT),
        ]);
    }

    public function comptes()
    {
        return $this->pdo->query('SELECT id, nom, email, role, cree_le FROM utilisateurs ORDER BY nom')->fetchAll();
    }

    // Change le rôle d'un compte. Il faut toujours garder un administrateur.
    public function changerRole($id, $role)
    {
        if (!in_array($role, ['utilisateur', 'gestionnaire', 'administrateur'])) {
            return false;
        }

        $requete = $this->pdo->prepare('SELECT role FROM utilisateurs WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ancienRole = $requete->fetchColumn();
        if ($ancienRole === false) {
            return false;
        }

        if ($ancienRole === 'administrateur' && $role !== 'administrateur') {
            $admins = $this->pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'administrateur'")->fetchColumn();
            if ($admins <= 1) {
                return false;
            }
        }

        $requete = $this->pdo->prepare('UPDATE utilisateurs SET role = :role WHERE id = :id');
        $requete->execute(['role' => $role, 'id' => $id]);
        return true;
    }

    // Change le nom et l'e-mail. Retourne un message d'erreur, ou null si tout va bien.
    public function changerInfos($id, $nom, $email)
    {
        $existant = $this->parEmail($email);
        if ($existant !== null && $existant['id'] != $id) {
            return 'Cette adresse e-mail est déjà utilisée.';
        }

        $requete = $this->pdo->prepare('UPDATE utilisateurs SET nom = :nom, email = :email WHERE id = :id');
        $requete->execute(['nom' => trim($nom), 'email' => strtolower(trim($email)), 'id' => $id]);
        return null;
    }

    // Change le mot de passe après avoir vérifié l'ancien.
    // Retourne un message d'erreur, ou null si tout va bien.
    public function changerMotDePasse($id, $ancien, $nouveau)
    {
        $requete = $this->pdo->prepare('SELECT mot_de_passe_hash FROM utilisateurs WHERE id = :id');
        $requete->execute(['id' => $id]);
        $hash = $requete->fetchColumn();

        if (!$hash || !password_verify($ancien, $hash)) {
            return 'Le mot de passe actuel est incorrect.';
        }
        if (!mot_de_passe_valide($nouveau)) {
            return 'Le nouveau mot de passe doit avoir au moins 8 caractères, avec une lettre et un chiffre.';
        }

        $requete = $this->pdo->prepare('UPDATE utilisateurs SET mot_de_passe_hash = :hash WHERE id = :id');
        $requete->execute(['hash' => password_hash($nouveau, PASSWORD_DEFAULT), 'id' => $id]);
        return null;
    }

    // ---------- Vérification de l'adresse e-mail ----------

    public function parId($id)
    {
        $requete = $this->pdo->prepare('SELECT * FROM utilisateurs WHERE id = :id');
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    // Crée un jeton aléatoire valable 24 h et retourne sa valeur EN CLAIR (pour le lien).
    // Seule l'empreinte SHA-256 est stockée : une fuite de la base ne donne aucun lien utilisable.
    // Les anciens jetons non utilisés de la personne sont supprimés (un seul lien valide à la fois).
    public function creerJetonVerification($utilisateurId, $nouvelEmail = null)
    {
        $this->pdo->prepare('DELETE FROM verifications_email WHERE utilisateur_id = :id AND utilise_le IS NULL')
            ->execute(['id' => $utilisateurId]);

        $jeton = bin2hex(random_bytes(32));
        $this->pdo->prepare(
            'INSERT INTO verifications_email (utilisateur_id, nouvel_email, jeton_hash, expire_le, cree_le)
             VALUES (:id, :email, :hash, :expire, :cree)'
        )->execute([
            'id' => $utilisateurId,
            'email' => $nouvelEmail !== null ? strtolower(trim($nouvelEmail)) : null,
            'hash' => hash('sha256', $jeton),
            'expire' => gmdate('Y-m-d H:i:s', time() + DUREE_JETON_VERIFICATION),
            'cree' => gmdate('Y-m-d H:i:s'),
        ]);
        return $jeton;
    }

    // Date (UTC) du dernier lien envoyé, ou null.
    public function dernierEnvoiVerification($utilisateurId)
    {
        $requete = $this->pdo->prepare('SELECT MAX(cree_le) FROM verifications_email WHERE utilisateur_id = :id');
        $requete->execute(['id' => $utilisateurId]);
        return $requete->fetchColumn() ?: null;
    }

    // Valide un lien. Retourne ['ok' => true] ou ['ok' => false, 'erreur' => 'message'].
    public function confirmerVerification($jeton)
    {
        if (!is_string($jeton) || !preg_match('/^[a-f0-9]{64}$/', $jeton)) {
            return ['ok' => false, 'erreur' => 'Ce lien n’est pas valide.'];
        }

        $this->pdo->beginTransaction();
        try {
            $requete = $this->pdo->prepare('SELECT * FROM verifications_email WHERE jeton_hash = :hash');
            $requete->execute(['hash' => hash('sha256', $jeton)]);
            $ligne = $requete->fetch();

            if (!$ligne) {
                $resultat = ['ok' => false, 'erreur' => 'Ce lien n’est pas valide.'];
            } elseif ($ligne['utilise_le'] !== null) {
                $resultat = ['ok' => false, 'erreur' => 'Ce lien a déjà été utilisé.'];
            } elseif ($ligne['expire_le'] < gmdate('Y-m-d H:i:s')) {
                $resultat = ['ok' => false, 'erreur' => 'Ce lien a expiré. Demande un nouveau lien depuis ton profil.'];
            } else {
                $maintenant = gmdate('Y-m-d H:i:s');
                if ($ligne['nouvel_email'] !== null) {
                    // Changement d'adresse : on remplace l'ancienne seulement maintenant.
                    $existant = $this->parEmail($ligne['nouvel_email']);
                    if ($existant !== null && $existant['id'] != $ligne['utilisateur_id']) {
                        $this->pdo->rollBack();
                        return ['ok' => false, 'erreur' => 'Cette adresse e-mail est déjà utilisée par un autre compte.'];
                    }
                    $this->pdo->prepare(
                        'UPDATE utilisateurs SET email = :email, email_en_attente = NULL, email_verifie_le = :date WHERE id = :id'
                    )->execute(['email' => $ligne['nouvel_email'], 'date' => $maintenant, 'id' => $ligne['utilisateur_id']]);
                } else {
                    $this->pdo->prepare('UPDATE utilisateurs SET email_verifie_le = :date WHERE id = :id')
                        ->execute(['date' => $maintenant, 'id' => $ligne['utilisateur_id']]);
                }
                // Usage unique : le jeton est marqué comme utilisé.
                $this->pdo->prepare('UPDATE verifications_email SET utilise_le = :date WHERE id = :id')
                    ->execute(['date' => $maintenant, 'id' => $ligne['id']]);
                $resultat = ['ok' => true, 'utilisateur_id' => (int) $ligne['utilisateur_id']];
            }
            $this->pdo->commit();
            return $resultat;
        } catch (Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }
    }

    // Change seulement le nom (l'e-mail passe par la vérification).
    public function changerNom($id, $nom)
    {
        $this->pdo->prepare('UPDATE utilisateurs SET nom = :nom WHERE id = :id')
            ->execute(['nom' => trim($nom), 'id' => $id]);
    }

    // Mémorise la nouvelle adresse sans toucher à l'ancienne. Retourne un message d'erreur ou null.
    public function demanderChangementEmail($id, $email)
    {
        $existant = $this->parEmail($email);
        if ($existant !== null && $existant['id'] != $id) {
            return 'Cette adresse e-mail est déjà utilisée.';
        }
        $this->pdo->prepare('UPDATE utilisateurs SET email_en_attente = :email WHERE id = :id')
            ->execute(['email' => strtolower(trim($email)), 'id' => $id]);
        return null;
    }

    // Abandonne le changement d'adresse : l'ancienne adresse reste, le lien devient inutilisable.
    public function annulerChangementEmail($id)
    {
        $this->pdo->prepare('UPDATE utilisateurs SET email_en_attente = NULL WHERE id = :id')->execute(['id' => $id]);
        $this->pdo->prepare('DELETE FROM verifications_email WHERE utilisateur_id = :id AND utilise_le IS NULL AND nouvel_email IS NOT NULL')
            ->execute(['id' => $id]);
    }
}
