<?php

declare(strict_types=1);

final class CatalogueController
{
    public function __construct(private PDO $pdo) {}

    public function produits(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $categorie = max(0, (int) ($_GET['categorie'] ?? 0));
        $sortKey = (string) ($_GET['sort'] ?? 'nom');
        $allowed = ['nom' => 'p.nom', 'prix' => 'p.prix', 'stock' => 'p.stock'];
        $order = $allowed[$sortKey] ?? 'p.nom';
        $direction = strtoupper((string) ($_GET['direction'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
        $sql = 'SELECT p.id, p.nom, p.prix, p.stock, c.nom AS categorie FROM produits p JOIN categories c ON c.id=p.categorie_id WHERE p.supprime_le IS NULL';
        $params = [];
        if ($q !== '') { $sql .= ' AND (p.nom LIKE :q OR c.nom LIKE :q)'; $params[':q'] = '%' . $q . '%'; }
        if ($categorie > 0) { $sql .= ' AND p.categorie_id=:categorie'; $params[':categorie'] = $categorie; }
        $sql .= " ORDER BY $order $direction, p.id";
        $stmt = $this->pdo->prepare($sql); $stmt->execute($params);
        $categories = $this->pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
        Flight::render('produits/index.php', ['titre' => 'Produits', 'produits' => $stmt->fetchAll(), 'categories' => $categories, 'q' => $q, 'categorie' => $categorie, 'sort' => $sortKey, 'direction' => $direction]);
    }

    public function commandes(): void
    {
        $stmt = $this->pdo->query('SELECT co.id, co.statut, co.cree_le, cl.nom AS client, u.nom AS utilisateur, COALESCE(SUM(l.quantite*l.prix_unitaire),0) AS total FROM commandes co JOIN clients cl ON cl.id=co.client_id JOIN utilisateurs u ON u.id=co.utilisateur_id LEFT JOIN lignes_commande l ON l.commande_id=co.id GROUP BY co.id ORDER BY co.cree_le DESC, co.id DESC');
        Flight::render('commandes/index.php', ['titre' => 'Commandes', 'commandes' => $stmt->fetchAll()]);
    }
}
