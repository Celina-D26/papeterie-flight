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

    // ---------- Mot de passe oublié ----------

    // Nombre de demandes pour cette adresse pendant les $minutes dernières minutes (adresse connue ou non).
    public function demandesRecentes($email, $minutes)
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM reinitialisations_mot_de_passe WHERE email = :email AND cree_le > :depuis');
        $requete->execute(['email' => strtolower(trim($email)), 'depuis' => gmdate('Y-m-d H:i:s', time() - $minutes * 60)]);
        return (int) $requete->fetchColumn();
    }

    // Enregistre une demande et retourne le jeton EN CLAIR. Si l'adresse n'a pas de compte,
    // la demande est enregistrée sans jeton utilisable : le jeton retourné ne marchera jamais.
    // Les anciens jetons non utilisés du compte sont supprimés : un seul code valable à la fois.
    public function creerDemandeReinitialisation($email, $duree)
    {
        $email = strtolower(trim($email));
        $utilisateur = $this->parEmail($email);
        $jeton = bin2hex(random_bytes(16));

        if ($utilisateur) {
            $this->pdo->prepare('UPDATE reinitialisations_mot_de_passe SET utilise_le = :date WHERE utilisateur_id = :id AND utilise_le IS NULL')
                ->execute(['date' => gmdate('Y-m-d H:i:s'), 'id' => $utilisateur['id']]);
        }
        $this->pdo->prepare(
            'INSERT INTO reinitialisations_mot_de_passe (email, utilisateur_id, jeton_hash, expire_le, cree_le)
             VALUES (:email, :id, :hash, :expire, :cree)'
        )->execute([
            'email' => $email,
            'id' => $utilisateur['id'] ?? null,
            'hash' => $utilisateur ? hash('sha256', $jeton) : null,
            'expire' => gmdate('Y-m-d H:i:s', time() + $duree),
            'cree' => gmdate('Y-m-d H:i:s'),
        ]);

        return ['jeton' => $jeton, 'utilisateur' => $utilisateur];
    }

    // Contrôle un code. Retourne ['ok' => true, 'id' => id de la demande] ou ['ok' => false, 'erreur' => message].
    public function verifierJetonReinitialisation($email, $jeton)
    {
        $jeton = strtolower(trim((string) $jeton));
        $requete = $this->pdo->prepare('SELECT * FROM reinitialisations_mot_de_passe WHERE jeton_hash = :hash AND email = :email');
        $requete->execute(['hash' => hash('sha256', $jeton), 'email' => strtolower(trim($email))]);
        $ligne = $requete->fetch();

        if (!$ligne) {
            return ['ok' => false, 'erreur' => 'Code incorrect.'];
        }
        if ($ligne['utilise_le'] !== null) {
            return ['ok' => false, 'erreur' => 'Ce code a déjà été utilisé ou remplacé. Génère-en un nouveau.'];
        }
        if ($ligne['expire_le'] < gmdate('Y-m-d H:i:s')) {
            return ['ok' => false, 'erreur' => 'Ce code a expiré. Génère-en un nouveau.'];
        }
        return ['ok' => true, 'id' => (int) $ligne['id'], 'utilisateur_id' => (int) $ligne['utilisateur_id']];
    }

    // Change le mot de passe et brûle le jeton (usage unique) dans la même transaction.
    // Retourne un message d'erreur, ou null si tout va bien.
    public function reinitialiserMotDePasse($demandeId, $email, $jeton, $nouveau)
    {
        if (!mot_de_passe_valide($nouveau)) {
            return 'Le mot de passe doit avoir au moins 8 caractères, avec une lettre et un chiffre.';
        }

        $this->pdo->beginTransaction();
        $controle = $this->verifierJetonReinitialisation($email, $jeton);
        if (!$controle['ok'] || $controle['id'] !== (int) $demandeId) {
            $this->pdo->rollBack();
            return $controle['erreur'] ?? 'Code incorrect.';
        }

        $this->pdo->prepare('UPDATE utilisateurs SET mot_de_passe_hash = :hash WHERE id = :id')
            ->execute(['hash' => password_hash($nouveau, PASSWORD_DEFAULT), 'id' => $controle['utilisateur_id']]);
        $this->pdo->prepare('UPDATE reinitialisations_mot_de_passe SET utilise_le = :date WHERE id = :id')
            ->execute(['date' => gmdate('Y-m-d H:i:s'), 'id' => $demandeId]);
        $this->pdo->commit();
        return null;
    }

    // ---------- Préférences ----------

    // Préférences d'une personne ; sans ligne enregistrée : français, notifications activées.
    public function preferences($id)
    {
        $requete = $this->pdo->prepare('SELECT langue, notifications FROM preferences_utilisateur WHERE utilisateur_id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne ? ['langue' => $ligne['langue'], 'notifications' => (int) $ligne['notifications']]
                      : ['langue' => 'fr', 'notifications' => 1];
    }

    // Crée ou met à jour la ligne. Retourne false si la langue n'est pas dans la liste autorisée.
    public function enregistrerPreferences($id, $langue, $notifications)
    {
        if (!isset(langues_disponibles()[$langue])) {
            return false;
        }
        $this->pdo->prepare(
            'INSERT INTO preferences_utilisateur (utilisateur_id, langue, notifications, modifie_le)
             VALUES (:id, :langue, :notifications, :date)
             ON CONFLICT(utilisateur_id) DO UPDATE SET langue = excluded.langue,
                 notifications = excluded.notifications, modifie_le = excluded.modifie_le'
        )->execute([
            'id' => $id,
            'langue' => $langue,
            'notifications' => $notifications ? 1 : 0,
            'date' => date('Y-m-d H:i:s'),
        ]);
        return true;
    }
}
