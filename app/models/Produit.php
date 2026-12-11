<?php
// Accès aux tables "produits" et "categories".

class Produit
{
    // Moins de 10 unités : stock bas. Moins de 20 : stock moyen.
    const STOCK_BAS = 10;
    const STOCK_MOYEN = 20;

    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ----- Catégories -----

    public function categories()
    {
        return $this->pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
    }

    // Retourne false si le nom existe déjà.
    public function creerCategorie($nom)
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE nom = :nom');
        $requete->execute(['nom' => $nom]);
        if ($requete->fetchColumn() > 0) {
            return false;
        }

        $requete = $this->pdo->prepare('INSERT INTO categories (nom) VALUES (:nom)');
        return $requete->execute(['nom' => $nom]);
    }

    // Retourne false si le nom est déjà pris par une autre catégorie.
    public function renommerCategorie($id, $nom)
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE nom = :nom AND id != :id');
        $requete->execute(['nom' => $nom, 'id' => $id]);
        if ($requete->fetchColumn() > 0) {
            return false;
        }

        $requete = $this->pdo->prepare('UPDATE categories SET nom = :nom WHERE id = :id');
        $requete->execute(['nom' => $nom, 'id' => $id]);
        return $requete->rowCount() > 0;
    }

    // Refuse de supprimer une catégorie qui contient encore des produits.
    public function supprimerCategorie($id)
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM produits WHERE categorie_id = :id');
        $requete->execute(['id' => $id]);
        if ($requete->fetchColumn() > 0) {
            return false;
        }

        $requete = $this->pdo->prepare('DELETE FROM categories WHERE id = :id');
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    // ----- Produits -----

    public function nombreActifs()
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM produits WHERE supprime_le IS NULL')->fetchColumn();
    }

    public function nombreStockBas()
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM produits WHERE supprime_le IS NULL AND stock < :limite');
        $requete->execute(['limite' => self::STOCK_BAS]);
        return (int) $requete->fetchColumn();
    }

    public function trouver($id)
    {
        $requete = $this->pdo->prepare('SELECT * FROM produits WHERE id = :id AND supprime_le IS NULL');
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    // Un produit actif avec le nom de sa catégorie (pour la fiche produit).
    public function trouverAvecCategorie($id)
    {
        $requete = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, c.nom AS categorie
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             WHERE p.id = :id AND p.supprime_le IS NULL'
        );
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    // Retourne une page de produits : ['elements' => [...], 'total' => nombre].
    public function page($page, $taillePage, $recherche, $categorieId, $filtreStock, $tri, $sens)
    {
        // Le tri vient de l'URL : on n'accepte que des colonnes connues.
        $colonnes = ['nom' => 'p.nom', 'categorie' => 'c.nom', 'prix' => 'p.prix', 'stock' => 'p.stock'];
        $colonne = $colonnes[$tri] ?? 'p.nom';
        $sens = ($sens === 'DESC') ? 'DESC' : 'ASC';

        $conditions = 'p.supprime_le IS NULL';
        $parametres = [];

        if ($recherche !== '') {
            $conditions .= ' AND (p.nom LIKE :recherche OR c.nom LIKE :recherche)';
            $parametres['recherche'] = '%' . $recherche . '%';
        }
        if ($categorieId > 0) {
            $conditions .= ' AND p.categorie_id = :categorie';
            $parametres['categorie'] = $categorieId;
        }
        if ($filtreStock === 'bas') {
            $conditions .= ' AND p.stock < ' . self::STOCK_BAS;
        } elseif ($filtreStock === 'disponible') {
            $conditions .= ' AND p.stock >= ' . self::STOCK_BAS;
        }

        $from = ' FROM produits p JOIN categories c ON c.id = p.categorie_id WHERE ' . $conditions;

        $requete = $this->pdo->prepare('SELECT COUNT(*)' . $from);
        $requete->execute($parametres);
        $total = (int) $requete->fetchColumn();

        $sql = 'SELECT p.id, p.nom, p.prix, p.stock, c.nom AS categorie' . $from
             . ' ORDER BY ' . $colonne . ' ' . $sens . ', p.id'
             . ' LIMIT ' . (int) $taillePage . ' OFFSET ' . (int) (($page - 1) * $taillePage);
        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);

        return ['elements' => $requete->fetchAll(), 'total' => $total];
    }

    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO produits (categorie_id, nom, prix, stock) VALUES (:categorie_id, :nom, :prix, :stock)'
        );
        $requete->execute($donnees);
        return (int) $this->pdo->lastInsertId();
    }

    public function modifier($id, $donnees)
    {
        $donnees['id'] = $id;
        $requete = $this->pdo->prepare(
            'UPDATE produits SET categorie_id = :categorie_id, nom = :nom, prix = :prix, stock = :stock
             WHERE id = :id AND supprime_le IS NULL'
        );
        $requete->execute($donnees);
        return $requete->rowCount() > 0;
    }

    // Suppression "logique" : les anciennes commandes gardent leur produit.
    public function supprimer($id)
    {
        $requete = $this->pdo->prepare(
            'UPDATE produits SET supprime_le = CURRENT_TIMESTAMP WHERE id = :id AND supprime_le IS NULL'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    // ----- Corbeille -----

    public function corbeille()
    {
        return $this->pdo->query(
            'SELECT p.id, p.nom, p.prix, p.stock, p.supprime_le, c.nom AS categorie,
                    (SELECT COUNT(*) FROM lignes_commande WHERE produit_id = p.id) AS nombre_lignes
             FROM produits p LEFT JOIN categories c ON c.id = p.categorie_id
             WHERE p.supprime_le IS NOT NULL ORDER BY p.supprime_le DESC, p.id DESC'
        )->fetchAll();
    }

    // Remet un produit au catalogue (même prix, même stock). Sa catégorie existe toujours :
    // une catégorie qui contient des produits, même retirés, ne peut pas être supprimée.
    public function restaurer($id)
    {
        $requete = $this->pdo->prepare('UPDATE produits SET supprime_le = NULL WHERE id = :id AND supprime_le IS NOT NULL');
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    // Efface la ligne pour de bon, depuis la corbeille et seulement si aucune commande ne l'utilise.
    // Retourne true, ou un message d'erreur.
    public function supprimerDefinitivement($id)
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM produits WHERE id = :id AND supprime_le IS NOT NULL');
        $requete->execute(['id' => $id]);
        if ($requete->fetchColumn() == 0) {
            return 'Ce produit n’est pas dans la corbeille.';
        }
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM lignes_commande WHERE produit_id = :id');
        $requete->execute(['id' => $id]);
        if ($requete->fetchColumn() > 0) {
            return 'Ce produit figure dans des commandes : il reste dans la corbeille pour conserver l’historique des ventes.';
        }
        $this->pdo->prepare('DELETE FROM produits WHERE id = :id')->execute(['id' => $id]);
        return true;
    }
}
