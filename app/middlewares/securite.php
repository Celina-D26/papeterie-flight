<?php
declare(strict_types=1);

function jeton_csrf(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verifier_csrf(): bool
{
    return isset($_POST['_csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['_csrf']);
}

function exiger_connexion(): void
{
    if (empty($_SESSION['utilisateur'])) { Flight::redirect('/connexion'); exit; }
}

function exiger_roles(array $roles): void
{
    exiger_connexion();
    if (!in_array($_SESSION['utilisateur']['role'], $roles, true)) { Flight::halt(403, 'Accès interdit.'); }
}
