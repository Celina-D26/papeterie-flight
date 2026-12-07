<?php

declare(strict_types=1);

final class AccueilController
{
    public function index(): void
    {
        Flight::render('accueil.php', ['titre' => 'Papeterie']);
    }
}
