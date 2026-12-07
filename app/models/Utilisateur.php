<?php
declare(strict_types=1);

final class Utilisateur
{
    public function __construct(private PDO $pdo) {}

    public function parEmail(string $email): ?array
    {
        $s = $this->pdo->prepare('SELECT id, nom, email, mot_de_passe_hash, role FROM utilisateurs WHERE email = :email');
        $s->execute(['email' => strtolower(trim($email))]);
        return $s->fetch() ?: null;
    }

    public function creer(string $nom, string $email, string $motDePasse): bool
    {
        try {
            $s = $this->pdo->prepare("INSERT INTO utilisateurs (nom,email,mot_de_passe_hash,role) VALUES (:nom,:email,:hash,'utilisateur')");
            return $s->execute(['nom' => trim($nom), 'email' => strtolower(trim($email)), 'hash' => password_hash($motDePasse, PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }

    public function changerProfil(int $id, string $nom, string $email): bool
    {
        try {
            $s = $this->pdo->prepare('UPDATE utilisateurs SET nom=:nom,email=:email WHERE id=:id');
            return $s->execute(['nom'=>trim($nom),'email'=>strtolower(trim($email)),'id'=>$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }

    public function changerMotDePasse(int $id, string $ancien, string $nouveau): bool
    {
        $s=$this->pdo->prepare('SELECT mot_de_passe_hash FROM utilisateurs WHERE id=:id');
        $s->execute(['id'=>$id]); $hash=$s->fetchColumn();
        if (!$hash || !password_verify($ancien, $hash)) return false;
        $s=$this->pdo->prepare('UPDATE utilisateurs SET mot_de_passe_hash=:hash WHERE id=:id');
        return $s->execute(['hash'=>password_hash($nouveau,PASSWORD_DEFAULT),'id'=>$id]);
    }
}
