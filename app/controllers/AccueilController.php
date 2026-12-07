<?php

declare(strict_types=1);

final class AccueilController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        $stats = ['clients'=>0,'produits'=>0,'commandes'=>0];
        if (!empty($_SESSION['utilisateur']) && in_array($_SESSION['utilisateur']['role'], ['gestionnaire','administrateur'], true)) {
            $stats['clients']=(int)$this->pdo->query('SELECT COUNT(*) FROM clients WHERE supprime_le IS NULL')->fetchColumn();
            $stats['produits']=(int)$this->pdo->query('SELECT COUNT(*) FROM produits WHERE supprime_le IS NULL')->fetchColumn();
            $stats['commandes']=(int)$this->pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='en_cours'")->fetchColumn();
        }
        Flight::render('accueil.php', ['titre' => 'Papeterie','stats'=>$stats]);
    }
}
