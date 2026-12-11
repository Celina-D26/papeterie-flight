<?php
// Petites fonctions utilisées dans les vues et les contrôleurs.

// Protège un texte avant de l'afficher dans la page HTML.
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Langues disponibles (code => nom affiché dans son propre alphabet) ; 'fr' est la langue par défaut.
function langues_disponibles()
{
    return ['fr' => 'Français', 'en' => 'English'];
}

// Langue de la personne connectée (préférence lue dans la base à chaque page), sinon le français.
function langue_courante()
{
    $langue = $_SESSION['utilisateur']['langue'] ?? 'fr';
    return isset(langues_disponibles()[$langue]) ? $langue : 'fr';
}

// Traduit un texte : t('menu.clients') ou t('alerte.stock_bas_texte', ['n' => 3, 'seuil' => 10]).
// Une clé absente de la langue choisie retombe sur le français, puis sur la clé elle-même.
function t($cle, $valeurs = [], $langue = null)
{
    static $fichiers = [];
    $langue = $langue ?? langue_courante();
    foreach ([$langue, 'fr'] as $code) {
        if (!isset($fichiers[$code])) {
            $fichier = __DIR__ . '/lang/' . $code . '.php';
            $fichiers[$code] = is_file($fichier) ? require $fichier : [];
        }
        if (isset($fichiers[$code][$cle])) {
            $texte = $fichiers[$code][$cle];
            foreach ($valeurs as $nom => $valeur) {
                $texte = str_replace('{' . $nom . '}', (string) $valeur, $texte);
            }
            return $texte;
        }
    }
    return $cle;
}

// 245000 devient "245 000 Ar".
function prix($montant)
{
    return number_format((int) $montant, 0, ',', ' ') . ' Ar';
}

// "2026-12-05 10:30:00" devient "05/12/2026".
function date_fr($date)
{
    if (!$date) {
        return '';
    }
    return date('d/m/Y', strtotime($date));
}

// Même chose, mais écrit "Aujourd'hui" pour la date du jour.
function date_ou_aujourdhui($date)
{
    if (!$date) {
        return 'Aucune commande';
    }
    if (date('Y-m-d', strtotime($date)) === date('Y-m-d')) {
        return 'Aujourd’hui';
    }
    return date_fr($date);
}

// "2025-03-12" devient "mars 2025".
function mois_annee($date)
{
    $mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
             'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $temps = strtotime($date);
    return $mois[(int) date('n', $temps)] . ' ' . date('Y', $temps);
}

// Numéro de commande : 42 devient "CMD-0042".
function reference_commande($id)
{
    return 'CMD-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
}

// Texte du statut d'une commande.
function libelle_statut($statut, $langue = null)
{
    return in_array($statut, ['en_cours', 'payee', 'annulee']) ? t('statut.' . $statut, [], $langue) : $statut;
}

// Petit badge coloré avec une icône (la couleur n'est jamais seule).
function badge_statut($statut)
{
    $icones = ['en_cours' => '…', 'payee' => '✓', 'annulee' => '✕'];
    $classes = ['en_cours' => 'badge-orange', 'payee' => 'badge-vert', 'annulee' => 'badge-rouge'];
    return '<span class="badge ' . $classes[$statut] . '">' . $icones[$statut] . ' ' . e(libelle_statut($statut)) . '</span>';
}

// Badge de stock : stock bas, moyen ou normal.
function badge_stock($stock)
{
    if ($stock < Produit::STOCK_BAS) {
        return '<span class="badge badge-rouge">! Stock bas</span>';
    }
    if ($stock < Produit::STOCK_MOYEN) {
        return '<span class="badge badge-orange">… Stock moyen</span>';
    }
    return '<span class="badge badge-vert">✓ En stock</span>';
}

// Le mot de passe doit avoir 8 caractères, une lettre et un chiffre.
function mot_de_passe_valide($motDePasse)
{
    return strlen($motDePasse) >= 8
        && preg_match('/[A-Za-z]/', $motDePasse)
        && preg_match('/[0-9]/', $motDePasse);
}

// Lit un message "flash" (affiché une seule fois) puis l'efface de la session.
function lire_message($cle = 'flash')
{
    $message = $_SESSION[$cle] ?? null;
    unset($_SESSION[$cle]);
    return $message;
}

// Rôle de la personne connectée ('' si personne).
function role_connecte()
{
    return $_SESSION['utilisateur']['role'] ?? '';
}

// Nombre de pages pour une liste (au moins 1).
function nombre_de_pages($total, $taillePage)
{
    return max(1, (int) ceil($total / $taillePage));
}

// Lit le numéro de page dans l'URL (?page=2) et le garde dans les limites.
function page_demandee($pages)
{
    $page = (int) ($_GET['page'] ?? 1);
    return min(max(1, $page), $pages);
}

// Vrai si l'adresse e-mail de la personne connectée est vérifiée.
function email_verifie()
{
    return !empty($_SESSION['utilisateur']['email_verifie_le']);
}
