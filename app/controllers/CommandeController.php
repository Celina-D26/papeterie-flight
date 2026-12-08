<?php
// Commandes : liste, détail, saisie, paiement et annulation.

class CommandeController
{
    const PAR_PAGE = 6;

    private $commandes;

    public function __construct($commandes)
    {
        $this->commandes = $commandes;
    }

    // Un utilisateur simple ne voit que ses commandes. Le gestionnaire voit tout (null).
    private function filtreUtilisateur()
    {
        if (role_connecte() === 'utilisateur') {
            return (int) $_SESSION['utilisateur']['id'];
        }
        return null;
    }

    public function index()
    {
        $recherche = trim($_GET['q'] ?? '');
        $statut = $_GET['statut'] ?? '';
        $clientId = (int) ($_GET['client'] ?? 0);
        $periode = (int) ($_GET['periode'] ?? 0);
        if (!in_array($periode, [7, 30, 90])) {
            $periode = 0;
        }
        $dateDebut = $periode > 0 ? date('Y-m-d', strtotime('-' . $periode . ' days')) : '';
        $utilisateurId = $this->filtreUtilisateur();

        $resultat = $this->commandes->page(1, self::PAR_PAGE, $recherche, $statut, $clientId, $dateDebut, $utilisateurId);
        $pages = nombre_de_pages($resultat['total'], self::PAR_PAGE);
        $page = page_demandee($pages);
        if ($page > 1) {
            $resultat = $this->commandes->page($page, self::PAR_PAGE, $recherche, $statut, $clientId, $dateDebut, $utilisateurId);
        }

        Flight::render('commandes/index.php', [
            'titre' => 'Commandes',
            'commandes' => $resultat['elements'],
            'total' => $resultat['total'],
            'page' => $page,
            'pages' => $pages,
            'parPage' => self::PAR_PAGE,
            'q' => $recherche,
            'statut' => $statut,
            'client' => $clientId,
            'periode' => $periode,
            'clients' => $this->commandes->clients(),
            'enCours' => $this->commandes->nombreEnCours(),
            'message' => lire_message(),
        ]);
    }

    public function create()
    {
        // Venant d'une fiche produit (?produit=12) : ce produit est choisi sur la première ligne.
        $ancien = [];
        $produitId = (int) ($_GET['produit'] ?? 0);
        if ($produitId > 0) {
            $ancien = ['produit_id' => [$produitId], 'quantite' => [1]];
        }
        $this->afficherFormulaire(null, $ancien);
    }

    public function store()
    {
        exiger_csrf();
        if (!consommer_jeton_unique('creation_commande', $_POST['_jeton_unique'] ?? null)) {
            Flight::halt(409, 'Ce formulaire a déjà été envoyé ou a expiré. Recharge la page avant de réessayer.');
        }

        $clientId = (int) ($_POST['client_id'] ?? 0);
        $produits = $_POST['produit_id'] ?? [];
        $quantites = $_POST['quantite'] ?? [];

        // On regroupe les lignes : si un produit est choisi deux fois, les quantités s'additionnent.
        $lignes = [];
        foreach ($produits as $i => $produitId) {
            $produitId = (int) $produitId;
            $quantite = (int) ($quantites[$i] ?? 0);
            if ($produitId == 0 && $quantite == 0) {
                continue; // ligne vide du formulaire
            }
            if ($produitId == 0 || $quantite < 1) {
                $this->afficherFormulaire('Chaque article doit avoir un produit et une quantité supérieure à 0.', $_POST);
                return;
            }
            $lignes[$produitId] = ($lignes[$produitId] ?? 0) + $quantite;
        }

        $liste = [];
        foreach ($lignes as $produitId => $quantite) {
            $liste[] = ['produit_id' => $produitId, 'quantite' => $quantite];
        }

        try {
            $id = $this->commandes->creer($clientId, $_SESSION['utilisateur']['id'], $liste);
        } catch (Exception $erreur) {
            $this->afficherFormulaire($erreur->getMessage(), $_POST);
            return;
        }

        $_SESSION['flash'] = 'Commande enregistrée et stock mis à jour.';
        Flight::redirect('/commandes/' . $id);
    }

    public function show($id)
    {
        $commande = $this->commandes->trouver($id, $this->filtreUtilisateur());
        if (!$commande) {
            repondre_404('Cette commande est introuvable.');
            return;
        }

        Flight::render('commandes/show.php', [
            'titre' => reference_commande($id),
            'commande' => $commande,
            'message' => lire_message(),
        ]);
    }

    public function updateStatus($id)
    {
        exiger_csrf();
        $statut = $_POST['statut'] ?? '';

        if (!$this->commandes->changerStatut($id, $statut)) {
            Flight::halt(409, 'Cette commande est introuvable ou son statut a déjà changé.');
        }

        $_SESSION['flash'] = ($statut === 'annulee')
            ? 'Commande annulée : les articles sont remis en stock.'
            : 'Commande marquée comme payée.';
        Flight::redirect('/commandes/' . $id);
    }

    private function afficherFormulaire($erreur, $ancien)
    {
        Flight::render('commandes/form.php', [
            'titre' => 'Nouvelle commande',
            'clients' => $this->commandes->clients(),
            'produits' => $this->commandes->produitsDisponibles(),
            'erreur' => $erreur,
            'ancien' => $ancien,
            'jetonUnique' => nouveau_jeton_unique('creation_commande'),
        ]);
    }
}
