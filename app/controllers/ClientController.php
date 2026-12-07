<?php

declare(strict_types=1);

final class ClientController
{
    public function __construct(private Client $clients)
    {
    }

    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'nom');
        $direction = (string) ($_GET['direction'] ?? 'ASC');
        $result = $this->clients->page($page, 10, $search, $sort, $direction);
        $pages = max(1, (int) ceil($result['total'] / 10));
        if ($page > $pages) {
            $page = $pages;
            $result = $this->clients->page($page, 10, $search, $sort, $direction);
        }
        Flight::render('clients/index.php', [
            'titre' => 'Clients', 'clients' => $result['items'], 'page' => $page,
            'pages' => $pages, 'total' => $result['total'], 'q' => $search,
            'sort' => $sort, 'direction' => strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC',
            'message' => $this->flash(), 'csrf' => $this->csrfToken(),
        ]);
    }

    public function show(int $id): void
    {
        $client = $this->clients->trouver($id);
        if (!$client) { Flight::halt(404, 'Client introuvable.'); return; }
        Flight::render('clients/show.php', ['titre' => 'Fiche client', 'client' => $client, 'message' => $this->flash()]);
    }

    public function create(): void
    {
        Flight::render('clients/form.php', ['titre' => 'Nouveau client', 'client' => [], 'errors' => [], 'csrf' => $this->csrfToken()]);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        [$data, $errors] = $this->validate($_POST);
        if ($errors) { Flight::render('clients/form.php', ['titre' => 'Nouveau client', 'client' => $_POST, 'errors' => $errors, 'csrf' => $this->csrfToken()]); return; }
        $id = $this->clients->creer($data);
        $this->setFlash('Client ajouté.');
        Flight::redirect('/clients/' . $id);
    }

    public function edit(int $id): void
    {
        $client = $this->clients->trouver($id);
        if (!$client) { Flight::halt(404, 'Client introuvable.'); return; }
        Flight::render('clients/form.php', ['titre' => 'Modifier le client', 'client' => $client, 'errors' => [], 'csrf' => $this->csrfToken()]);
    }

    public function update(int $id): void
    {
        $this->verifyCsrf();
        if (!$this->clients->trouver($id)) { Flight::halt(404, 'Client introuvable.'); return; }
        [$data, $errors] = $this->validate($_POST);
        if ($errors) { Flight::render('clients/form.php', ['titre' => 'Modifier le client', 'client' => $_POST + ['id' => $id], 'errors' => $errors, 'csrf' => $this->csrfToken()]); return; }
        $this->clients->modifier($id, $data);
        $this->setFlash('Modifications enregistrées.');
        Flight::redirect('/clients/' . $id);
    }

    public function delete(int $id): void
    {
        $this->verifyCsrf();
        if (!$this->clients->supprimer($id)) { Flight::halt(404, 'Client introuvable ou déjà supprimé.'); return; }
        $this->setFlash('Client supprimé.');
        Flight::redirect('/clients');
    }

    private function validate(array $input): array
    {
        $nom = trim((string) ($input['nom'] ?? ''));
        $telephone = trim((string) ($input['telephone'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $adresse = trim((string) ($input['adresse'] ?? ''));
        $errors = [];
        if ($nom === '' || strlen($nom) > 480) $errors[] = 'Le nom est obligatoire et doit contenir au plus 120 caractères.';
        if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 1016)) $errors[] = 'Saisis une adresse e-mail valide.';
        if (strlen($telephone) > 160) $errors[] = 'Le téléphone ne doit pas dépasser 40 caractères.';
        if (strlen($adresse) > 2000) $errors[] = 'L’adresse ne doit pas dépasser 500 caractères.';
        return [[':nom' => $nom, ':telephone' => $telephone ?: null, ':email' => $email ?: null, ':adresse' => $adresse ?: null], $errors];
    }

    private function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function verifyCsrf(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['_csrf'] ?? ''))) { Flight::halt(403, 'Requête invalide. Recharge la page et réessaie.'); }
    }

    private function setFlash(string $message): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $_SESSION['flash'] = $message;
    }

    private function flash(): ?string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $message;
    }
}
