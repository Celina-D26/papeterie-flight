<?php

declare(strict_types=1);

final class ClientController
{
    public function __construct(private Client $clients)
    {
    }

    public function index(): void
    {
        Flight::render('clients/index.php', [
            'titre' => 'Clients',
            'clients' => $this->clients->tous(),
        ]);
    }
}
