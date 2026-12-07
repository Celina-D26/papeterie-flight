# Stack technique

- PHP 8.3
- FlightPHP 3 (`flightphp/core`)
- SQLite avec PDO (`pdo_sqlite`)
- Composer 2
- HTML, CSS natif et petites interactions JavaScript; aucune dépendance frontend

Vérifier l’environnement local :

```bash
php -v
composer --version
php -m | grep -E 'PDO|pdo_sqlite|sqlite3'
composer show flightphp/core
```

Le serveur de développement est celui intégré à PHP : `php -S localhost:8080 -t public public/index.php`. Le dernier argument branche les URL FlightPHP et `public/index.php` laisse les fichiers statiques existants passer directement. Les versions exactes peuvent varier d’un poste à l’autre; `composer.lock` fixe la version FlightPHP installée.
