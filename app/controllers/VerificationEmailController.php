<?php
// Vérification de l'adresse e-mail : page d'état, renvoi du lien, confirmation, boîte mail simulée.

class VerificationEmailController
{
    private $utilisateurs;

    public function __construct($utilisateurs)
    {
        $this->utilisateurs = $utilisateurs;
    }

    // Page "Vérifier mon adresse e-mail".
    public function index()
    {
        Flight::render('auth/verification-email.php', [
            'titre' => 'Vérification de l’adresse e-mail',
            'succes' => lire_message(),
            'erreur' => lire_message('flash_verification'),
        ]);
    }

    // Renvoie un lien (au plus un par minute).
    public function renvoyer()
    {
        exiger_csrf();
        $utilisateur = $_SESSION['utilisateur'];
        $retour = ($_POST['retour'] ?? '') === '/profil' ? '/profil' : '/verification-email';

        if (!$utilisateur['email_en_attente'] && $utilisateur['email_verifie_le']) {
            $_SESSION['flash'] = 'Ton adresse e-mail est déjà vérifiée.';
            Flight::redirect($retour);
            return;
        }

        $attente = attente_renvoi($this->utilisateurs, $utilisateur['id']);
        if ($attente > 0) {
            $_SESSION['flash_verification'] = 'Patiente ' . $attente . ' secondes avant de demander un nouveau lien.';
            Flight::redirect('/verification-email');
            return;
        }

        // Changement d'adresse en cours : le lien part vers la nouvelle adresse.
        $nouvelle = $utilisateur['email_en_attente'] ?: null;
        envoyer_lien_verification($this->utilisateurs, $utilisateur, $nouvelle);
        $_SESSION['flash'] = 'Un nouveau lien a été envoyé à ' . ($nouvelle ?? $utilisateur['email']) . '.';
        Flight::redirect($retour);
    }

    public function annulerChangement()
    {
        exiger_csrf();
        $this->utilisateurs->annulerChangementEmail($_SESSION['utilisateur']['id']);
        $_SESSION['flash'] = 'Changement d’adresse annulé : ton adresse actuelle est conservée.';
        Flight::redirect('/profil');
    }

    // Page ouverte depuis le lien de l'e-mail (accessible sans être connecté).
    public function confirmer($jeton)
    {
        $resultat = $this->utilisateurs->confirmerVerification($jeton);

        Flight::render('auth/verification-resultat.php', [
            'titre' => 'Vérification de l’adresse e-mail',
            'ok' => $resultat['ok'],
            'erreur' => $resultat['erreur'] ?? null,
            'connecte' => !empty($_SESSION['utilisateur']),
        ]);
    }

    // Boîte mail simulée : affiche les derniers e-mails envoyés à la personne connectée.
    public function boiteMail()
    {
        $adresses = array_filter([
            strtolower($_SESSION['utilisateur']['email']),
            strtolower((string) $_SESSION['utilisateur']['email_en_attente']),
        ]);

        $messages = [];
        if (getenv('PAPETERIE_ENV') !== 'production' && is_file(fichier_emails())) {
            foreach (array_reverse(file(fichier_emails(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)) as $ligne) {
                $message = json_decode($ligne, true);
                if ($message && in_array(strtolower($message['a']), $adresses)) {
                    $messages[] = $message;
                }
                if (count($messages) >= 10) {
                    break;
                }
            }
        }

        Flight::render('auth/boite-mail.php', ['titre' => 'Boîte mail (simulée)', 'messages' => $messages]);
    }
}
