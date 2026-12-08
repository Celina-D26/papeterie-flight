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
}
