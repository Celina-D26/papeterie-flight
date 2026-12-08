<?php
// Profil : modifier ses informations ou son mot de passe.

class ProfilController
{
    private $utilisateurs;

    public function __construct($utilisateurs)
    {
        $this->utilisateurs = $utilisateurs;
    }

    public function index()
    {
        $this->afficher(null, lire_message(), $_SESSION['utilisateur']['nom'], $_SESSION['utilisateur']['email']);
    }

    // Formulaire "Informations personnelles".
    public function enregistrer()
    {
        exiger_csrf();
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nom === '' || mb_strlen($nom) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->afficher(['infos' => 'Saisis un nom et une adresse e-mail valides.'], null, $nom, $email);
            return;
        }

        $erreur = $this->utilisateurs->changerInfos($_SESSION['utilisateur']['id'], $nom, $email);
        if ($erreur !== null) {
            $this->afficher(['infos' => $erreur], null, $nom, $email);
            return;
        }

        $_SESSION['flash'] = 'Profil enregistré. Vos modifications sont prises en compte.';
        Flight::redirect('/profil');
    }

    // Formulaire "Changer le mot de passe".
    public function changerMotDePasse()
    {
        exiger_csrf();
        $ancien = $_POST['ancien_mot_de_passe'] ?? '';
        $nouveau = $_POST['nouveau_mot_de_passe'] ?? '';

        $erreur = $this->utilisateurs->changerMotDePasse($_SESSION['utilisateur']['id'], $ancien, $nouveau);
        if ($erreur !== null) {
            $this->afficher(['motdepasse' => $erreur], null, $_SESSION['utilisateur']['nom'], $_SESSION['utilisateur']['email']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['flash'] = 'Mot de passe modifié.';
        Flight::redirect('/profil');
    }

    private function afficher($erreurs, $succes, $nom, $email)
    {
        Flight::render('profil/index.php', [
            'titre' => 'Mon profil',
            'erreurs' => $erreurs ?? [],
            'succes' => $succes,
            'nom' => $nom,
            'email' => $email,
        ]);
    }
}
