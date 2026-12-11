<?php
// Gestion des produits (écriture réservée au gestionnaire).

class ProduitController
{
    const PAR_PAGE = 6;

    private $produits;

    public function __construct($produits)
    {
        $this->produits = $produits;
    }

    public function index()
    {
        $recherche = trim($_GET['q'] ?? '');
        $categorieId = (int) ($_GET['categorie'] ?? 0);
        $stock = $_GET['stock'] ?? '';
        if (!in_array($stock, ['bas', 'disponible'])) {
            $stock = '';
        }
        $tri = $_GET['tri'] ?? 'nom';
        $sens = ($_GET['sens'] ?? 'ASC') === 'DESC' ? 'DESC' : 'ASC';

        $resultat = $this->produits->page(1, self::PAR_PAGE, $recherche, $categorieId, $stock, $tri, $sens);
        $pages = nombre_de_pages($resultat['total'], self::PAR_PAGE);
        $page = page_demandee($pages);
        if ($page > 1) {
            $resultat = $this->produits->page($page, self::PAR_PAGE, $recherche, $categorieId, $stock, $tri, $sens);
        }

        Flight::render('produits/index.php', [
            'titre' => 'Produits',
            'produits' => $resultat['elements'],
            'total' => $resultat['total'],
            'page' => $page,
            'pages' => $pages,
            'parPage' => self::PAR_PAGE,
            'q' => $recherche,
            'categorie' => $categorieId,
            'stock' => $stock,
            'tri' => $tri,
            'sens' => $sens,
            'categories' => $this->produits->categories(),
            'nombreActifs' => $this->produits->nombreActifs(),
            'stockBas' => $this->produits->nombreStockBas(),
            'message' => lire_message(),
        ]);
    }

    // Fiche d'un produit. Un identifiant inexistant donne une vraie 404.
    public function show($id)
    {
        $produit = $this->produits->trouverAvecCategorie($id);
        if (!$produit) {
            repondre_404('Ce produit est introuvable.');
            return;
        }

        Flight::render('produits/show.php', [
            'titre' => $produit['nom'],
            'produit' => $produit,
            'message' => lire_message(),
        ]);
    }

    public function create()
    {
        $this->afficherFormulaire('Nouveau produit', [], []);
    }

    public function store()
    {
        exiger_csrf();
        $jetonEnvoye = $_POST['_jeton_unique'] ?? null;
        if (!exiger_premier_envoi('creation_produit')) {
            return;
        }
        $erreurs = $this->valider($_POST);

        if ($erreurs) {
            $this->afficherFormulaire('Nouveau produit', $_POST, $erreurs);
            return;
        }

        $this->produits->creer($this->donnees($_POST));
        memoriser_resultat_jeton('creation_produit', $jetonEnvoye, '/produits');
        $_SESSION['flash'] = 'Produit ajouté.';
        Flight::redirect('/produits');
    }

    public function edit($id)
    {
        $produit = $this->produits->trouver($id);
        if (!$produit) {
            repondre_404('Ce produit est introuvable.');
            return;
        }
        $this->afficherFormulaire('Modifier le produit', $produit, []);
    }

    public function update($id)
    {
        exiger_csrf();
        if (!$this->produits->trouver($id)) {
            repondre_404('Ce produit est introuvable.');
            return;
        }

        $erreurs = $this->valider($_POST);
        if ($erreurs) {
            $saisie = $_POST;
            $saisie['id'] = $id;
            $this->afficherFormulaire('Modifier le produit', $saisie, $erreurs);
            return;
        }

        $this->produits->modifier($id, $this->donnees($_POST));
        $_SESSION['flash'] = 'Produit modifié.';
        Flight::redirect('/produits');
    }

    public function delete($id)
    {
        exiger_csrf();
        if (!$this->produits->supprimer($id)) {
            repondre_404('Ce produit est introuvable ou déjà retiré du catalogue.');
            return;
        }
        journaliser('produit_supprime_logique', 'Produit retiré du catalogue (supprime_le renseigné)', 'produit', $id);
        $_SESSION['flash'] = 'Produit retiré du catalogue.';
        Flight::redirect('/produits');
    }

    private function valider($saisie)
    {
        $erreurs = [];
        $nom = trim($saisie['nom'] ?? '');
        $categorieId = (int) ($saisie['categorie_id'] ?? 0);
        $prix = filter_var($saisie['prix'] ?? '', FILTER_VALIDATE_INT);
        $stock = filter_var($saisie['stock'] ?? '', FILTER_VALIDATE_INT);

        if ($nom === '' || mb_strlen($nom) > 200) {
            $erreurs['nom'] = 'Le nom est obligatoire (200 caractères maximum).';
        }

        $idsValides = array_column($this->produits->categories(), 'id');
        if (!in_array($categorieId, $idsValides)) {
            $erreurs['categorie_id'] = 'Choisis une catégorie.';
        }
        if ($prix === false || $prix < 0) {
            $erreurs['prix'] = 'Le prix doit être un nombre entier supérieur ou égal à 0.';
        }
        if ($stock === false || $stock < 0) {
            $erreurs['stock'] = 'Le stock doit être un nombre entier supérieur ou égal à 0.';
        }

        return $erreurs;
    }

    private function donnees($saisie)
    {
        return [
            'categorie_id' => (int) $saisie['categorie_id'],
            'nom' => trim($saisie['nom']),
            'prix' => (int) $saisie['prix'],
            'stock' => (int) $saisie['stock'],
        ];
    }

    private function afficherFormulaire($titre, $produit, $erreurs)
    {
        Flight::render('produits/form.php', [
            'titre' => $titre,
            'produit' => $produit,
            'categories' => $this->produits->categories(),
            'erreurs' => $erreurs,
            'jetonUnique' => nouveau_jeton_unique('creation_produit'),
        ]);
    }
}
