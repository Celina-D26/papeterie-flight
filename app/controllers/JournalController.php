<?php
// Écran /admin/journal : liste paginée du journal, avec filtres (administrateur).

class JournalController
{
    const PAR_PAGE = 15;

    private $utilisateurs;

    public function __construct($utilisateurs)
    {
        $this->utilisateurs = $utilisateurs;
    }

    public function index()
    {
        $pdo = Flight::get('pdo');

        // Filtres : on ne garde que des valeurs valides.
        $action = $_GET['action'] ?? '';
        if (!isset(actions_journal()[$action])) {
            $action = '';
        }
        $utilisateur = $_GET['utilisateur'] ?? '';
        $utilisateur = ($utilisateur === 'aucun') ? 'aucun' : ((int) $utilisateur > 0 ? (string) (int) $utilisateur : '');
        $du = $this->date($_GET['du'] ?? '');
        $au = $this->date($_GET['au'] ?? '');

        $conditions = [];
        $valeurs = [];
        if ($action !== '') {
            $conditions[] = 'j.action = :action';
            $valeurs['action'] = $action;
        }
        if ($utilisateur === 'aucun') {
            $conditions[] = 'j.utilisateur_id IS NULL';
        } elseif ($utilisateur !== '') {
            $conditions[] = 'j.utilisateur_id = :utilisateur';
            $valeurs['utilisateur'] = (int) $utilisateur;
        }
        if ($du !== '') {
            $conditions[] = 'j.cree_le >= :du';
            $valeurs['du'] = $du . ' 00:00:00';
        }
        if ($au !== '') {
            $conditions[] = 'j.cree_le <= :au';
            $valeurs['au'] = $au . ' 23:59:59';
        }
        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $requete = $pdo->prepare('SELECT COUNT(*) FROM journal_audit j ' . $where);
        $requete->execute($valeurs);
        $total = (int) $requete->fetchColumn();
        $pages = nombre_de_pages($total, self::PAR_PAGE);
        $page = page_demandee($pages);

        $requete = $pdo->prepare(
            'SELECT j.*, u.nom AS utilisateur_nom, u.email AS utilisateur_email
             FROM journal_audit j LEFT JOIN utilisateurs u ON u.id = j.utilisateur_id ' . $where .
            ' ORDER BY j.cree_le DESC, j.id DESC LIMIT ' . self::PAR_PAGE . ' OFFSET ' . (($page - 1) * self::PAR_PAGE)
        );
        $requete->execute($valeurs);

        Flight::render('administration/journal.php', [
            'titre' => 'Journal des actions',
            'lignes' => $requete->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'parPage' => self::PAR_PAGE,
            'actions' => actions_journal(),
            'comptes' => $this->utilisateurs->comptes(),
            'filtres' => ['action' => $action, 'utilisateur' => $utilisateur, 'du' => $du, 'au' => $au],
        ]);
    }

    // Accepte seulement une date AAAA-MM-JJ valide.
    private function date($valeur)
    {
        $d = DateTime::createFromFormat('Y-m-d', (string) $valeur);
        return ($d && $d->format('Y-m-d') === $valeur) ? $valeur : '';
    }
}
