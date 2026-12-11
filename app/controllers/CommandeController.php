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
        $enRetard = ($_GET['retard'] ?? '') === '1';
        $utilisateurId = $this->filtreUtilisateur();

        $resultat = $this->commandes->page(1, self::PAR_PAGE, $recherche, $statut, $clientId, $dateDebut, $utilisateurId, $enRetard);
        $pages = nombre_de_pages($resultat['total'], self::PAR_PAGE);
        $page = page_demandee($pages);
        if ($page > 1) {
            $resultat = $this->commandes->page($page, self::PAR_PAGE, $recherche, $statut, $clientId, $dateDebut, $utilisateurId, $enRetard);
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
            'enRetard' => $enRetard,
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
        $jetonEnvoye = $_POST['_jeton_unique'] ?? null;
        if (!exiger_premier_envoi('creation_commande')) {
            return;
        }

        $clientId = filter_var($_POST['client_id'] ?? null, FILTER_VALIDATE_INT);
        $produits = $_POST['produit_id'] ?? [];
        $quantites = $_POST['quantite'] ?? [];

        if ($clientId === false || $clientId === null || $clientId < 1) {
            $this->afficherFormulaire('Choisis un client valide.', $_POST);
            return;
        }
        if (!is_array($produits) || !is_array($quantites)) {
            $this->afficherFormulaire('Les articles de la commande sont invalides.', $_POST);
            return;
        }

        // On regroupe les lignes : si un produit est choisi deux fois, les quantités s'additionnent.
        $lignes = [];
        foreach ($produits as $i => $produitId) {
            $quantiteBrute = $quantites[$i] ?? '';
            if (($produitId === '' || $produitId === null) && ($quantiteBrute === '' || $quantiteBrute === null)) {
                continue; // ligne vide du formulaire
            }
            $produitIdValide = filter_var($produitId, FILTER_VALIDATE_INT);
            $quantiteValide = filter_var($quantiteBrute, FILTER_VALIDATE_INT);
            if ($produitIdValide === false || $produitIdValide === null || $produitIdValide < 1
                || $quantiteValide === false || $quantiteValide === null || $quantiteValide < 1) {
                $this->afficherFormulaire('Chaque article doit avoir un produit et une quantité supérieure à 0.', $_POST);
                return;
            }
            if (($lignes[$produitIdValide] ?? 0) > PHP_INT_MAX - $quantiteValide) {
                $this->afficherFormulaire('La quantité totale d’un produit dépasse la limite autorisée.', $_POST);
                return;
            }
            $lignes[$produitIdValide] = ($lignes[$produitIdValide] ?? 0) + $quantiteValide;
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

        memoriser_resultat_jeton('creation_commande', $jetonEnvoye, '/commandes/' . $id);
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

        $commande = $this->commandes->trouver($id);
        if (!$commande) {
            repondre_404('Cette commande est introuvable.');
            return;
        }
        // Transition contrôlée côté serveur : le formulaire HTML ne fait pas foi.
        if (!Commande::transitionPossible($commande['statut'], $statut)) {
            Flight::halt(409, 'Ce changement de statut n’est pas autorisé (« ' . libelle_statut($commande['statut']) . ' » vers « ' . e($statut) . ' »).');
        }
        if (!Commande::transitionAutorisee($commande['statut'], $statut, role_connecte())) {
            Flight::halt(403, 'Ton rôle ne permet pas ce changement de statut.');
        }
        if (!$this->commandes->changerStatut($id, $statut, $_SESSION['utilisateur']['id'])) {
            Flight::halt(409, 'Cette commande est introuvable ou son statut a déjà changé.');
        }
        $this->notifierAuteur($commande, $statut);
        journaliser('statut_commande_modifie', libelle_statut($commande['statut']) . ' → ' . libelle_statut($statut), 'commande', $id);

        $_SESSION['flash'] = ($statut === 'annulee')
            ? 'Commande annulée : les articles sont remis en stock.'
            : 'Commande marquée comme payée.';
        Flight::redirect('/commandes/' . $id);
    }

    // Notification (simulée, voir app/mail.php) : si la personne qui a saisi la commande a activé les
    // notifications dans ses préférences, qu'elle n'est pas celle qui change le statut et que son
    // adresse est vérifiée, elle reçoit un e-mail dans SA langue.
    private function notifierAuteur($commande, $nouveauStatut)
    {
        $auteurId = (int) $commande['utilisateur_id'];
        if ($auteurId === (int) $_SESSION['utilisateur']['id']) {
            return;
        }
        $pdo = Flight::get('pdo');
        $modeleUtilisateur = new Utilisateur($pdo);
        $auteur = $modeleUtilisateur->parId($auteurId);
        if (!$auteur || empty($auteur['email_verifie_le'])) {
            return;
        }
        $preferences = $modeleUtilisateur->preferences($auteurId);
        if (!$preferences['notifications']) {
            return;
        }

        $langue = $preferences['langue'];
        $valeurs = [
            'nom' => $auteur['nom'],
            'ref' => reference_commande($commande['id']),
            'ancien' => libelle_statut($commande['statut'], $langue),
            'nouveau' => libelle_statut($nouveauStatut, $langue),
            'statut' => libelle_statut($nouveauStatut, $langue),
        ];
        envoyer_email($auteur['email'], t('notif.sujet', $valeurs, $langue), t('notif.corps', $valeurs, $langue));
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
