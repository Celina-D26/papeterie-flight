<?php
// Corbeille : clients et produits supprimés (colonne supprime_le remplie).
// Voir et restaurer : gestionnaire et administrateur. Supprimer pour de bon : administrateur seulement.

class CorbeilleController
{
    private $clients;
    private $produits;

    public function __construct($clients, $produits)
    {
        $this->clients = $clients;
        $this->produits = $produits;
    }

    public function index()
    {
        Flight::render('corbeille/index.php', [
            'titre' => 'Corbeille',
            'clients' => $this->clients->corbeille(),
            'produits' => $this->produits->corbeille(),
            'succes' => lire_message(),
            'erreur' => lire_message('erreur'),
        ]);
    }

    public function restaurer($type, $id)
    {
        exiger_csrf();
        $modele = $this->modele($type);
        if (!$modele) {
            return;
        }

        if ($modele->restaurer($id)) {
            journaliser($this->action($type, 'restaure'), 'Retiré de la corbeille', $this->cible($type), $id);
            $_SESSION['flash'] = ($type === 'clients' ? 'Client' : 'Produit') . ' restauré.';
        } else {
            $_SESSION['erreur'] = 'Élément introuvable dans la corbeille (déjà restauré ?).';
        }
        Flight::redirect('/corbeille');
    }

    public function supprimer($type, $id)
    {
        exiger_csrf();
        $modele = $this->modele($type);
        if (!$modele) {
            return;
        }

        $resultat = $modele->supprimerDefinitivement($id);
        if ($resultat === true) {
            journaliser($this->action($type, 'supprime_definitif'), 'Ligne effacée de la base depuis la corbeille', $this->cible($type), $id);
            $_SESSION['flash'] = ($type === 'clients' ? 'Client' : 'Produit') . ' supprimé définitivement.';
        } else {
            $_SESSION['erreur'] = $resultat;
        }
        Flight::redirect('/corbeille');
    }

    // Seuls "clients" et "produits" existent dans la corbeille ; toute autre valeur donne une 404.
    private function modele($type)
    {
        if ($type === 'clients') {
            return $this->clients;
        }
        if ($type === 'produits') {
            return $this->produits;
        }
        repondre_404('Ce type d’élément n’existe pas dans la corbeille.');
        return null;
    }

    private function cible($type)
    {
        return $type === 'clients' ? 'client' : 'produit';
    }

    private function action($type, $suite)
    {
        return $this->cible($type) . '_' . $suite;
    }
}
