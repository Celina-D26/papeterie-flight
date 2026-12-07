<?php

declare(strict_types=1);

final class Client
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return list<array<string, mixed>> */
    public function tous(): array
    {
        $requete = $this->pdo->query(
            'SELECT id, nom, telephone, email, adresse, cree_le
             FROM clients WHERE supprime_le IS NULL ORDER BY nom, id'
        );

        return $requete->fetchAll();
    }
}
