<?php
// Envoi des e-mails. Dans ce projet l'envoi est SIMULÉ : chaque e-mail est ajouté à
// database/emails.log (une ligne JSON par message) et consultable sur la page /boite-mail.
// Aucun serveur SMTP n'est nécessaire, et aucun jeton ne passe ailleurs que dans ce fichier local.

const DUREE_JETON_VERIFICATION = 86400;   // 24 h
const DELAI_RENVOI_VERIFICATION = 60;     // 1 renvoi par minute au maximum

function fichier_emails()
{
    return __DIR__ . '/../database/emails.log';
}

function envoyer_email($destinataire, $sujet, $corps)
{
    // Pas de retour à la ligne dans l'adresse ni le sujet (injection d'en-têtes).
    if (preg_match('/[\r\n]/', $destinataire . $sujet)) {
        return false;
    }
    $ligne = json_encode([
        'date' => date('Y-m-d H:i:s'),
        'a' => $destinataire,
        'sujet' => $sujet,
        'corps' => $corps,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    return file_put_contents(fichier_emails(), $ligne . "\n", FILE_APPEND | LOCK_EX) !== false;
}

// Adresse du site pour construire les liens. PAPETERIE_URL dans .env est prioritaire :
// l'en-tête Host peut être falsifié par le client.
function url_site()
{
    $url = getenv('PAPETERIE_URL');
    if ($url !== false && $url !== '') {
        return rtrim($url, '/');
    }
    $schema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $hote = preg_match('/^[A-Za-z0-9.\-:]+$/', $_SERVER['HTTP_HOST'] ?? '') ? $_SERVER['HTTP_HOST'] : 'localhost:8080';
    return $schema . '://' . $hote;
}

// Secondes à attendre avant de pouvoir renvoyer un lien (0 = c'est possible).
function attente_renvoi($utilisateurs, $utilisateurId)
{
    $dernier = $utilisateurs->dernierEnvoiVerification($utilisateurId);
    if ($dernier === null) {
        return 0;
    }
    return max(0, DELAI_RENVOI_VERIFICATION - (time() - strtotime($dernier . ' UTC')));
}

// Crée un jeton et envoie le lien. $nouvelEmail est renseigné pour un changement d'adresse :
// le lien est alors envoyé à la NOUVELLE adresse.
function envoyer_lien_verification($utilisateurs, $utilisateur, $nouvelEmail = null)
{
    $jeton = $utilisateurs->creerJetonVerification($utilisateur['id'], $nouvelEmail);
    $lien = url_site() . '/verification-email/' . $jeton;
    $destinataire = $nouvelEmail ?? $utilisateur['email'];

    $corps = "Bonjour " . $utilisateur['nom'] . ",\n\n"
        . ($nouvelEmail
            ? "Tu as demandé à utiliser cette adresse pour ton compte Papeterie. Confirme-la avec ce lien :\n"
            : "Confirme ton adresse e-mail pour ton compte Papeterie avec ce lien :\n")
        . $lien . "\n\n"
        . "Ce lien est valable 24 heures et ne fonctionne qu'une seule fois.\n"
        . "Si tu n'es pas à l'origine de cette demande, ignore ce message.";

    return envoyer_email($destinataire, 'Papeterie : confirme ton adresse e-mail', $corps);
}
