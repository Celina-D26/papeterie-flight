<?php

declare(strict_types=1);

final class Client
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return array{items: list<array<string, mixed>>, total: int} */
    public function page(int $page, int $perPage, string $search, string $sort, string $direction): array
    {
        $columns = ['nom' => 'nom', 'email' => 'email', 'cree_le' => 'cree_le'];
        $order = $columns[$sort] ?? 'nom';
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $where = 'supprime_le IS NULL';
        $params = [];
        if ($search !== '') {
            $where .= ' AND (nom LIKE :q OR email LIKE :q OR telephone LIKE :q)';
            $params[':q'] = '%' . $search . '%';
        }
        $count = $this->pdo->prepare("SELECT COUNT(*) FROM clients WHERE $where");
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $stmt = $this->pdo->prepare("SELECT id, nom, telephone, email, adresse, cree_le FROM clients WHERE $where ORDER BY $order $direction, id LIMIT :limit OFFSET :offset");
        foreach ($params as $key => $value) $stmt->bindValue($key, $value, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();
        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nom, telephone, email, adresse, cree_le FROM clients WHERE id = ? AND supprime_le IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function creer(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO clients (nom, telephone, email, adresse) VALUES (:nom, :telephone, :email, :adresse)');
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId();
    }

    public function modifier(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare('UPDATE clients SET nom = :nom, telephone = :telephone, email = :email, adresse = :adresse WHERE id = :id AND supprime_le IS NULL');
        $stmt->execute($data + [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function supprimer(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE clients SET supprime_le = CURRENT_TIMESTAMP WHERE id = ? AND supprime_le IS NULL');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}
