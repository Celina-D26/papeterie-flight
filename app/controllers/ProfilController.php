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

        $id = $_SESSION['utilisateur']['id'];
        $this->utilisateurs->changerNom($id, $nom);

        // Nouvelle adresse : elle doit être vérifiée avant de remplacer l'ancienne.
        if (strtolower($email) !== strtolower($_SESSION['utilisateur']['email'])) {
            if (($attente = attente_renvoi($this->utilisateurs, $id)) > 0) {
                $this->afficher(['infos' => 'Patiente ' . $attente . ' secondes avant de demander un nouveau lien.'], null, $nom, $email);
                return;
            }
            $erreur = $this->utilisateurs->demanderChangementEmail($id, $email);
            if ($erreur !== null) {
                $this->afficher(['infos' => $erreur], null, $nom, $email);
                return;
            }
            envoyer_lien_verification($this->utilisateurs, $_SESSION['utilisateur'], strtolower($email));
            $_SESSION['flash'] = 'Nom enregistré. Un lien a été envoyé à ' . strtolower($email)
                . ' : ton ancienne adresse reste utilisée jusqu’à la confirmation.';
            Flight::redirect('/profil');
            return;
        }

        $_SESSION['flash'] = 'Profil enregistré. Vos modifications sont prises en compte.';
        Flight::redirect('/profil');
    }

    // Formulaire "Préférences" : langue et notifications, enregistrées dans la base (pas dans un cookie).
    public function enregistrerPreferences()
    {
        exiger_csrf();
        $langue = $_POST['langue'] ?? '';
        $notifications = !empty($_POST['notifications']);

        if (!$this->utilisateurs->enregistrerPreferences($_SESSION['utilisateur']['id'], $langue, $notifications)) {
            $this->afficher(['prefs' => t('prefs.invalide')], null, $_SESSION['utilisateur']['nom'], $_SESSION['utilisateur']['email']);
            return;
        }

        // Le message s'affiche dans la nouvelle langue.
        $_SESSION['flash'] = t('prefs.enregistrees', [], $langue);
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
        journaliser('mot_de_passe_modifie', 'Depuis le profil', 'utilisateur', $_SESSION['utilisateur']['id']);
        $_SESSION['flash'] = 'Mot de passe modifié.';
        Flight::redirect('/profil');
    }

    private function afficher($erreurs, $succes, $nom, $email)
    {
        Flight::render('profil/index.php', [
            'titre' => t('profil.titre'),
            'erreurs' => $erreurs ?? [],
            'succes' => $succes,
            'nom' => $nom,
            'email' => $email,
        ]);
    }
}
