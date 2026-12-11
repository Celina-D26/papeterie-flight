<?php
// Gestion des clients : liste, fiche, création, modification, suppression.

class ClientController
{
    const PAR_PAGE = 6;

    private $clients;

    public function __construct($clients)
    {
        $this->clients = $clients;
    }

    public function index()
    {
        $recherche = trim($_GET['q'] ?? '');
        $tri = $_GET['tri'] ?? 'nom';
        $sens = ($_GET['sens'] ?? 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $activite = $_GET['activite'] ?? '';
        if (!in_array($activite, ['30_jours', 'sans_commande'])) {
            $activite = '';
        }

        // On compte d'abord les résultats pour connaître le nombre de pages.
        $resultat = $this->clients->page(1, self::PAR_PAGE, $recherche, $tri, $sens, $activite);
        $pages = nombre_de_pages($resultat['total'], self::PAR_PAGE);
        $page = page_demandee($pages);
        if ($page > 1) {
            $resultat = $this->clients->page($page, self::PAR_PAGE, $recherche, $tri, $sens, $activite);
        }

        Flight::render('clients/index.php', [
            'titre' => 'Clients',
            'clients' => $resultat['items'],
            'total' => $resultat['total'],
            'page' => $page,
            'pages' => $pages,
            'parPage' => self::PAR_PAGE,
            'q' => $recherche,
            'tri' => $tri,
            'sens' => $sens,
            'activite' => $activite,
            'message' => lire_message(),
        ]);
    }

    public function show($id)
    {
        $client = $this->clients->trouver($id);
        if (!$client) {
            repondre_404('Ce client est introuvable.');
            return;
        }

        Flight::render('clients/show.php', [
            'titre' => $client['nom'],
            'client' => $client,
            'commandes' => $this->clients->commandes($id),
            'message' => lire_message(),
        ]);
    }

    public function create()
    {
        Flight::render('clients/form.php', [
            'titre' => 'Nouveau client',
            'client' => [],
            'erreurs' => [],
            'jetonUnique' => nouveau_jeton_unique('creation_client'),
        ]);
    }

    public function store()
    {
        exiger_csrf();
        $jetonEnvoye = $_POST['_jeton_unique'] ?? null;
        if (!exiger_premier_envoi('creation_client')) {
            return;
        }
        $erreurs = $this->valider($_POST);

        if ($erreurs) {
            Flight::render('clients/form.php', [
                'titre' => 'Nouveau client',
                'client' => $_POST,
                'erreurs' => $erreurs,
                'jetonUnique' => nouveau_jeton_unique('creation_client'),
            ]);
            return;
        }

        $id = $this->clients->creer($this->donnees($_POST));
        memoriser_resultat_jeton('creation_client', $jetonEnvoye, '/clients/' . $id);
        $_SESSION['flash'] = 'Client ajouté.';
        Flight::redirect('/clients/' . $id);
    }

    public function edit($id)
    {
        $client = $this->clients->trouver($id);
        if (!$client) {
            repondre_404('Ce client est introuvable.');
            return;
        }

        Flight::render('clients/form.php', [
            'titre' => 'Modifier le client',
            'client' => $client,
            'erreurs' => [],
        ]);
    }

    public function update($id)
    {
        exiger_csrf();
        $client = $this->clients->trouver($id);
        if (!$client) {
            repondre_404('Ce client est introuvable.');
            return;
        }

        $erreurs = $this->valider($_POST);
        if ($erreurs) {
            // On garde ce que la personne a tapé, mais on conserve l'identifiant.
            $saisie = $_POST;
            $saisie['id'] = $id;
            Flight::render('clients/form.php', [
                'titre' => 'Modifier le client',
                'client' => $saisie,
                'erreurs' => $erreurs,
            ]);
            return;
        }

        $this->clients->modifier($id, $this->donnees($_POST));
        $_SESSION['flash'] = 'Modifications enregistrées.';
        Flight::redirect('/clients/' . $id);
    }

    public function delete($id)
    {
        exiger_csrf();
        if (!$this->clients->supprimer($id)) {
            repondre_404('Ce client est introuvable ou déjà supprimé.');
            return;
        }

        journaliser('client_supprime_logique', 'Client masqué (supprime_le renseigné)', 'client', $id);
        $_SESSION['flash'] = 'Client supprimé.';
        Flight::redirect('/clients');
    }

    // Vérifie les champs. Retourne un tableau d'erreurs (vide si tout est bon).
    private function valider($saisie)
    {
        $erreurs = [];
        $nom = trim($saisie['nom'] ?? '');
        $email = trim($saisie['email'] ?? '');
        $telephone = trim($saisie['telephone'] ?? '');
        $adresse = trim($saisie['adresse'] ?? '');

        if ($nom === '') {
            $erreurs['nom'] = 'Saisissez le nom du client.';
        } elseif (mb_strlen($nom) > 120) {
            $erreurs['nom'] = 'Le nom ne doit pas dépasser 120 caractères.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'L’adresse e-mail doit contenir un @ et un domaine valide.';
        }
        if (mb_strlen($telephone) > 40) {
            $erreurs['telephone'] = 'Le téléphone ne doit pas dépasser 40 caractères.';
        }
        if (mb_strlen($adresse) > 500) {
            $erreurs['adresse'] = 'L’adresse ne doit pas dépasser 500 caractères.';
        }

        return $erreurs;
    }

    // Prépare les valeurs pour la base : un champ vide devient NULL.
    private function donnees($saisie)
    {
        $telephone = trim($saisie['telephone'] ?? '');
        $email = trim($saisie['email'] ?? '');
        $adresse = trim($saisie['adresse'] ?? '');

        return [
            'nom' => trim($saisie['nom']),
            'telephone' => $telephone !== '' ? $telephone : null,
            'email' => $email !== '' ? $email : null,
            'adresse' => $adresse !== '' ? $adresse : null,
        ];
    }
}
