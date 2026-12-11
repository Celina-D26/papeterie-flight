<?php
// Inscription, connexion et déconnexion.

class AuthController
{
    private $utilisateurs;

    public function __construct($utilisateurs)
    {
        $this->utilisateurs = $utilisateurs;
    }

    public function connexion()
    {
        Flight::render('auth/connexion.php', [
            'titre' => 'Connexion',
            'erreur' => null,
            'email' => '',
            'succes' => lire_message('flash_auth'),
        ]);
    }

    public function traiterConnexion()
    {
        exiger_csrf();

        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        // Limite les essais : 5 erreurs maximum pendant 15 minutes.
        if (time() - ($_SESSION['auth_debut'] ?? 0) > 900) {
            $_SESSION['auth_debut'] = time();
            $_SESSION['auth_echecs'] = 0;
        }
        if ($_SESSION['auth_echecs'] >= 5) {
            journaliser('connexion_bloquee', 'E-mail saisi : ' . $email);
            $this->afficherErreur($email, 'Trop de tentatives. Attends 15 minutes avant de réessayer.');
            return;
        }

        $utilisateur = $this->utilisateurs->parEmail($email);

        // Même message pour un e-mail inconnu et un mauvais mot de passe :
        // on ne dit pas à un inconnu quels e-mails existent.
        if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
            $_SESSION['auth_echecs']++;
            // On note l'e-mail saisi (jamais le mot de passe) et le compte visé s'il existe.
            journaliser('connexion_echouee', 'E-mail saisi : ' . $email, $utilisateur ? 'utilisateur' : null, $utilisateur['id'] ?? null, null);
            $this->afficherErreur($email, 'Adresse e-mail ou mot de passe incorrect.');
            return;
        }

        $this->connecter($utilisateur);
        Flight::redirect($this->destinationApresConnexion());
    }

    // Ouvre la session de la personne (utilisé par la connexion et l'inscription).
    private function connecter($utilisateur)
    {
        // Nouvel identifiant de session après la connexion (évite le vol de session).
        session_regenerate_id(true);
        unset($_SESSION['auth_echecs'], $_SESSION['auth_debut']);
        unset($utilisateur['mot_de_passe_hash']);
        $_SESSION['utilisateur'] = $utilisateur;
    }

    // Les routes protégées enregistrent uniquement un chemin local de retour.
    private function destinationApresConnexion()
    {
        $destination = $_SESSION['retour_apres_connexion'] ?? '/tableau-de-bord';
        unset($_SESSION['retour_apres_connexion']);
        if (!is_string($destination) || !isset($destination[0]) || $destination[0] !== '/' || substr($destination, 0, 2) === '//'
            || strpos($destination, '\\') !== false || strpos($destination, "\r") !== false || strpos($destination, "\n") !== false) {
            return '/tableau-de-bord';
        }
        return $destination;
    }

    private function afficherErreur($email, $erreur)
    {
        Flight::render('auth/connexion.php', [
            'titre' => 'Connexion',
            'erreur' => $erreur,
            'email' => $email,
            'succes' => null,
        ]);
    }

    public function inscription()
    {
        $this->afficherInscription();
    }

    private function afficherInscription($erreur = null, $nom = '', $email = '')
    {
        Flight::render('auth/inscription.php', [
            'titre' => 'Créer un compte',
            'erreur' => $erreur,
            'nom' => $nom,
            'email' => $email,
            'codeEntrepriseConfigure' => (getenv('PAPETERIE_CODE_ENTREPRISE') !== false && getenv('PAPETERIE_CODE_ENTREPRISE') !== ''),
            'codeEntrepriseValide' => !empty($_SESSION['inscription_autorisee']),
        ]);
    }

    public function verifierCodeEntreprise()
    {
        exiger_csrf();

        $codeAttendu = getenv('PAPETERIE_CODE_ENTREPRISE');
        $codeRecu = trim($_POST['code_entreprise'] ?? '');

        if ($codeAttendu === false || $codeAttendu === '') {
            $this->afficherInscription('L’inscription est momentanément indisponible. Le code de l’entreprise n’est pas configuré.');
            return;
        }

        if ($codeRecu === '' || !hash_equals($codeAttendu, $codeRecu)) {
            $this->afficherInscription('Code de l’entreprise incorrect. Demandez le code à votre responsable.');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['inscription_autorisee'] = true;
        Flight::redirect('/inscription');
    }

    public function traiterInscription()
    {
        exiger_csrf();

        if (empty($_SESSION['inscription_autorisee'])) {
            $this->afficherInscription('Saisissez d’abord le code de l’entreprise.');
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $erreur = null;

        if ($nom === '' || strlen($nom) > 200) {
            $erreur = 'Le nom est obligatoire (200 caractères maximum).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Saisis une adresse e-mail valide.';
        } elseif (!mot_de_passe_valide($motDePasse)) {
            $erreur = 'Le mot de passe doit avoir au moins 8 caractères, avec une lettre et un chiffre.';
        } elseif (!$this->utilisateurs->creer($nom, $email, $motDePasse)) {
            $erreur = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($erreur !== null) {
            $this->afficherInscription($erreur, $nom, $email);
            return;
        }

        // Le compte est créé : on connecte directement la personne, sans repasser par la connexion.
        $nouveau = $this->utilisateurs->parEmail($email);
        envoyer_lien_verification($this->utilisateurs, $nouveau);
        $this->connecter($nouveau);
        unset($_SESSION['inscription_autorisee']);
        $_SESSION['flash'] = 'Compte créé. Bienvenue dans la papeterie ! Un lien de vérification a été envoyé à ' . $nouveau['email'] . '.';
        Flight::redirect($this->destinationApresConnexion());
    }

    public function deconnexion()
    {
        exiger_csrf();
        $_SESSION = [];
        session_regenerate_id(true);
        Flight::redirect('/');
    }

    // ---------- Mot de passe oublié ----------
    // Étape 1 : e-mail + bouton "Générer le code". Étape 2 : afficher le code, le saisir.
    // Étape 3 : nouveau mot de passe, seulement si le code est correct, non expiré et non utilisé.

    const DUREE_CODE = 900;          // secondes (15 minutes) ; PAPETERIE_DUREE_CODE dans .env la remplace (ex. 10 pour une démo)
    const DEMANDES_MAX = 3;          // demandes par adresse
    const ESSAIS_CODE_MAX = 5;       // saisies de code erronées

    // "10 secondes" ou "15 minutes", pour les messages.
    public static function dureeCode()
    {
        $configuree = (int) getenv('PAPETERIE_DUREE_CODE');
        return ($configuree >= 5 && $configuree <= 86400) ? $configuree : self::DUREE_CODE;
    }

    public static function dureeCodeEnTexte()
    {
        $duree = self::dureeCode();
        return $duree < 60 ? $duree . ' secondes' : intdiv($duree, 60) . ' minutes';
    }

    public function motDePasseOublie()
    {
        if (isset($_GET['recommencer'])) {
            $this->oublierReinitialisation();
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }
        $this->afficherReinitialisation(null, trim($_GET['email'] ?? ''));
    }

    public function genererCodeReinitialisation()
    {
        exiger_csrf();
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->afficherReinitialisation('Saisis une adresse e-mail valide.', $email);
            return;
        }
        // Même limite et même message que l'adresse existe ou non.
        if ($this->utilisateurs->demandesRecentes($email, 15) >= self::DEMANDES_MAX) {
            $this->afficherReinitialisation('Trop de demandes pour cette adresse. Réessaie dans 15 minutes.', $email);
            return;
        }

        $demande = $this->utilisateurs->creerDemandeReinitialisation($email, self::dureeCode());
        if ($demande['utilisateur']) {
            envoyer_email(
                $demande['utilisateur']['email'],
                'Papeterie : code de réinitialisation du mot de passe',
                "Bonjour " . $demande['utilisateur']['nom'] . ",\n\nTon code de réinitialisation : " . $demande['jeton']
                . "\n\nIl est valable " . self::dureeCodeEnTexte() . " et ne sert qu'une fois.\nSi tu n'as rien demandé, ignore ce message."
            );
        }

        $this->oublierReinitialisation();
        $_SESSION['reinit_email'] = strtolower($email);
        // Mode démonstration : le code est montré à l'écran (l'e-mail est simulé). En production il ne l'est pas.
        if (getenv('PAPETERIE_ENV') !== 'production') {
            $_SESSION['reinit_code_demo'] = $demande['jeton'];
        }
        Flight::redirect('/mot-de-passe-oublie');
    }

    public function verifierCodeReinitialisation()
    {
        exiger_csrf();
        if (empty($_SESSION['reinit_email'])) {
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        // Limite les essais : 5 codes faux, puis il faut redemander un code.
        if (($_SESSION['reinit_echecs'] ?? 0) >= self::ESSAIS_CODE_MAX) {
            $this->afficherReinitialisation('Trop d’essais. Recommence avec un nouveau code.');
            return;
        }

        $resultat = $this->utilisateurs->verifierJetonReinitialisation($_SESSION['reinit_email'], $_POST['code'] ?? '');
        if (!$resultat['ok']) {
            $_SESSION['reinit_echecs'] = ($_SESSION['reinit_echecs'] ?? 0) + 1;
            $this->afficherReinitialisation($resultat['erreur']);
            return;
        }

        $_SESSION['reinit_valide'] = ['demande' => $resultat['id'], 'code' => trim($_POST['code'])];
        unset($_SESSION['reinit_echecs']);
        Flight::redirect('/mot-de-passe-oublie');
    }

    public function enregistrerNouveauMotDePasse()
    {
        exiger_csrf();
        if (empty($_SESSION['reinit_email']) || empty($_SESSION['reinit_valide'])) {
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        $erreur = $this->utilisateurs->reinitialiserMotDePasse(
            $_SESSION['reinit_valide']['demande'],
            $_SESSION['reinit_email'],
            $_SESSION['reinit_valide']['code'],
            $_POST['nouveau_mot_de_passe'] ?? ''
        );
        if ($erreur !== null) {
            // Un code devenu invalide (expiré...) ramène à l'étape 1 ; un mot de passe trop faible reste à l'étape 3.
            if (strpos($erreur, 'mot de passe') === false) {
                $this->oublierReinitialisation();
            }
            $this->afficherReinitialisation($erreur);
            return;
        }

        $compte = $this->utilisateurs->parEmail($_SESSION['reinit_email']);
        $this->oublierReinitialisation();
        journaliser('mot_de_passe_reinitialise', 'Via le code de réinitialisation', 'utilisateur', $compte['id'] ?? null, null);
        $_SESSION['flash_auth'] = 'Mot de passe modifié. Tu peux te connecter avec le nouveau.';
        Flight::redirect('/connexion');
    }

    private function oublierReinitialisation()
    {
        unset($_SESSION['reinit_email'], $_SESSION['reinit_code_demo'], $_SESSION['reinit_valide'], $_SESSION['reinit_echecs']);
    }

    private function afficherReinitialisation($erreur, $email = '')
    {
        $etape = !empty($_SESSION['reinit_valide']) ? 3 : (!empty($_SESSION['reinit_email']) ? 2 : 1);
        Flight::render('auth/mot-de-passe-oublie.php', [
            'titre' => 'Mot de passe oublié',
            'etape' => $etape,
            'erreur' => $erreur,
            'email' => $email !== '' ? $email : ($_SESSION['reinit_email'] ?? ''),
            'codeDemo' => $_SESSION['reinit_code_demo'] ?? null,
        ]);
    }
}
