<?php
declare(strict_types=1);

final class AuthController
{
    public function __construct(private Utilisateur $utilisateurs) {}
    public function connexion(): void { Flight::render('auth/connexion.php', ['erreur'=>null]); }
    public function traiterConnexion(): void
    {
        if (!verifier_csrf()) { Flight::halt(400, 'Formulaire expiré.'); }
        $u=$this->utilisateurs->parEmail((string)($_POST['email']??''));
        if (!$u || !password_verify((string)($_POST['mot_de_passe']??''),$u['mot_de_passe_hash'])) {
            Flight::render('auth/connexion.php',['erreur'=>'Adresse e-mail ou mot de passe incorrect.']); return;
        }
        session_regenerate_id(true); unset($u['mot_de_passe_hash']); $_SESSION['utilisateur']=$u;
        Flight::redirect('/');
    }
    public function inscription(): void { Flight::render('auth/inscription.php',['erreur'=>null]); }
    public function traiterInscription(): void
    {
        if (!verifier_csrf()) Flight::halt(400,'Formulaire expiré.');
        $nom=trim((string)($_POST['nom']??'')); $email=trim((string)($_POST['email']??'')); $mdp=(string)($_POST['mot_de_passe']??'');
        if ($nom==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($mdp)<10) {
            Flight::render('auth/inscription.php',['erreur'=>'Vérifiez les champs. Le mot de passe doit contenir au moins 10 caractères.']); return;
        }
        if (!$this->utilisateurs->creer($nom,$email,$mdp)) { Flight::render('auth/inscription.php',['erreur'=>'Cette adresse e-mail est déjà utilisée.']); return; }
        Flight::redirect('/connexion');
    }
    public function deconnexion(): void
    {
        if (!verifier_csrf()) Flight::halt(400,'Formulaire expiré.');
        $_SESSION=[]; session_regenerate_id(true); Flight::redirect('/');
    }
}
