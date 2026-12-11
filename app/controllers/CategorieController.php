<?php
// Gestion des catégories de produits (gestionnaire).

class CategorieController
{
    private $produits;

    public function __construct($produits)
    {
        $this->produits = $produits;
    }

    public function index()
    {
        Flight::render('categories/index.php', [
            'titre' => 'Catégories',
            'categories' => $this->produits->categories(),
            'erreur' => lire_message('erreur'),
            'succes' => lire_message('flash'),
        ]);
    }

    public function creer()
    {
        exiger_csrf();
        $nom = trim($_POST['nom'] ?? '');

        if ($nom === '' || mb_strlen($nom) > 100) {
            $_SESSION['erreur'] = 'Le nom est obligatoire (100 caractères maximum).';
        } elseif (!$this->produits->creerCategorie($nom)) {
            $_SESSION['erreur'] = 'Une catégorie porte déjà ce nom.';
        } else {
            $_SESSION['flash'] = 'Catégorie ajoutée.';
        }
        Flight::redirect('/categories');
    }

    public function renommer($id)
    {
        exiger_csrf();
        $nom = trim($_POST['nom'] ?? '');

        if ($nom === '' || mb_strlen($nom) > 100) {
            $_SESSION['erreur'] = 'Le nom est obligatoire (100 caractères maximum).';
        } elseif (!$this->produits->renommerCategorie($id, $nom)) {
            $_SESSION['erreur'] = 'Catégorie introuvable ou nom déjà utilisé.';
        } else {
            $_SESSION['flash'] = 'Catégorie modifiée.';
        }
        Flight::redirect('/categories');
    }

    public function supprimer($id)
    {
        exiger_csrf();

        if (!$this->produits->supprimerCategorie($id)) {
            $_SESSION['erreur'] = 'Catégorie introuvable, ou elle contient encore des produits.';
        } else {
            journaliser('categorie_supprimee_definitive', 'Ligne supprimée de la table categories', 'categorie', $id);
            $_SESSION['flash'] = 'Catégorie supprimée.';
        }
        Flight::redirect('/categories');
    }
}
