<?php
// Page d'accueil : tableau de bord (gestionnaire et utilisateur), page simple pour l'administrateur.

class AccueilController
{
    private $clients;
    private $produits;
    private $commandes;

    public function __construct($clients, $produits, $commandes)
    {
        $this->clients = $clients;
        $this->produits = $produits;
        $this->commandes = $commandes;
    }

    public function index()
    {
        // Période du graphique en semaines (6 par défaut).
        $semaines = (int) ($_GET['semaines'] ?? 6);
        if (!in_array($semaines, [4, 6, 12])) {
            $semaines = 6;
        }

        $donnees = ['titre' => t('menu.tableau_de_bord'), 'semaines' => $semaines, 'message' => lire_message()];

        // Le tableau de bord est pour le gestionnaire et l'utilisateur.
        // Un utilisateur ne voit que ses propres commandes dans les chiffres.
        $role = role_connecte();
        if ($role === 'gestionnaire' || $role === 'utilisateur') {
            $utilisateurId = ($role === 'utilisateur') ? (int) $_SESSION['utilisateur']['id'] : null;
            $donnees['nombreClients'] = $this->clients->nombreActifs();
            $donnees['nombreProduits'] = $this->produits->nombreActifs();
            $donnees['stockBas'] = $this->produits->nombreStockBas();
            $donnees['clientsCeMois'] = $this->clients->nombreCeMois();
            $donnees['enCours'] = $this->commandes->nombreEnCours($utilisateurId);
            $donnees['enRetard'] = $this->commandes->nombreEnRetard($utilisateurId);
            $donnees['aPreparer'] = $this->commandes->nombreEnCoursAujourdhui($utilisateurId);
            $dateDebut = date('Y-m-d', strtotime('-' . ($semaines * 7 - 1) . ' days'));
            $donnees['chiffreAffaires'] = $this->commandes->chiffreAffaires($dateDebut, $utilisateurId);
            $donnees['barres'] = $this->commandes->parJour($semaines * 7, $utilisateurId);
            $donnees['recentes'] = $this->commandes->recentes(4, $utilisateurId);
        }

        Flight::render('accueil.php', $donnees);
    }
}
