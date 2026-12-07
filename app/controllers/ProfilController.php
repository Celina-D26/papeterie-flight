<?php
declare(strict_types=1);

final class ProfilController
{
    public function __construct(private Utilisateur $utilisateurs) {}
    public function index(): void { Flight::render('profil/index.php',['erreur'=>null,'succes'=>null]); }
    public function enregistrer(): void
    {
        if (!verifier_csrf()) Flight::halt(400,'Formulaire expiré.');
        $u=$_SESSION['utilisateur']; $nom=trim((string)($_POST['nom']??'')); $email=trim((string)($_POST['email']??''));
        if ($nom==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) { Flight::render('profil/index.php',['erreur'=>'Nom ou adresse e-mail invalide.','succes'=>null]); return; }
        if (!$this->utilisateurs->changerProfil((int)$u['id'],$nom,$email)) { Flight::render('profil/index.php',['erreur'=>'Cette adresse e-mail est déjà utilisée.','succes'=>null]); return; }
        $_SESSION['utilisateur']['nom']=$nom; $_SESSION['utilisateur']['email']=strtolower($email);
        if (!empty($_POST['nouveau_mot_de_passe']) && (strlen((string)$_POST['nouveau_mot_de_passe'])<10 || !$this->utilisateurs->changerMotDePasse((int)$u['id'],(string)($_POST['ancien_mot_de_passe']??''),(string)$_POST['nouveau_mot_de_passe']))) {
            Flight::render('profil/index.php',['erreur'=>'Mot de passe actuel incorrect ou nouveau mot de passe trop court.','succes'=>null]); return;
        }
        Flight::render('profil/index.php',['erreur'=>null,'succes'=>'Profil enregistré.']);
    }
}
