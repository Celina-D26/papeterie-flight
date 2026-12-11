<?php
// Accès à la table "clients".

class Client
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Retourne une page de clients : ['items' => [...], 'total' => nombre].
    public function page($page, $taillePage, $recherche, $tri, $sens, $activite = '')
    {
        // Le tri vient de l'URL : on n'accepte que des colonnes connues.
        $colonnes = ['nom' => 'clients.nom', 'email' => 'clients.email', 'activite' => 'derniere_activite'];
        $colonne = $colonnes[$tri] ?? 'clients.nom';
        $sens = ($sens === 'DESC') ? 'DESC' : 'ASC';

        // Les clients supprimés (supprime_le rempli) sont cachés.
        $conditions = 'clients.supprime_le IS NULL';
        $parametres = [];

        if ($recherche !== '') {
            $conditions .= ' AND (clients.nom LIKE :recherche OR clients.email LIKE :recherche OR clients.telephone LIKE :recherche)';
            $parametres['recherche'] = '%' . $recherche . '%';
        }
        if ($activite === '30_jours') {
            $conditions .= " AND clients.id IN (SELECT client_id FROM commandes WHERE cree_le >= datetime('now', '-30 days'))";
        } elseif ($activite === 'sans_commande') {
            $conditions .= ' AND clients.id NOT IN (SELECT client_id FROM commandes)';
        }

        // Nombre total de résultats (pour la pagination).
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM clients WHERE ' . $conditions);
        $requete->execute($parametres);
        $total = (int) $requete->fetchColumn();

        // Les clients de la page demandée, avec la date de leur dernière commande.
        $sql = 'SELECT clients.*, 
                       (SELECT MAX(cree_le) FROM commandes WHERE client_id = clients.id) AS derniere_activite
                FROM clients
                WHERE ' . $conditions . '
                ORDER BY ' . $colonne . ' ' . $sens . ', clients.id
                LIMIT ' . (int) $taillePage . ' OFFSET ' . (int) (($page - 1) * $taillePage);
        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);

        return ['items' => $requete->fetchAll(), 'total' => $total];
    }

    public function trouver($id)
    {
        $requete = $this->pdo->prepare('SELECT * FROM clients WHERE id = :id AND supprime_le IS NULL');
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    // Les commandes d'un client, de la plus récente à la plus ancienne.
    public function commandes($id)
    {
        $requete = $this->pdo->prepare(
            'SELECT c.id, c.cree_le, c.statut,
                    COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
             FROM commandes c
             LEFT JOIN lignes_commande l ON l.commande_id = c.id
             WHERE c.client_id = :id
             GROUP BY c.id
             ORDER BY c.cree_le DESC, c.id DESC'
        );
        $requete->execute(['id' => $id]);
        return $requete->fetchAll();
    }

    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO clients (nom, telephone, email, adresse) VALUES (:nom, :telephone, :email, :adresse)'
        );
        $requete->execute($donnees);
        return (int) $this->pdo->lastInsertId();
    }

    public function modifier($id, $donnees)
    {
        $donnees['id'] = $id;
        $requete = $this->pdo->prepare(
            'UPDATE clients SET nom = :nom, telephone = :telephone, email = :email, adresse = :adresse
             WHERE id = :id AND supprime_le IS NULL'
        );
        $requete->execute($donnees);
        return $requete->rowCount() > 0;
    }

    // Suppression "logique" : on remplit supprime_le pour garder l'historique des commandes.
    public function supprimer($id)
    {
        $requete = $this->pdo->prepare(
            'UPDATE clients SET supprime_le = CURRENT_TIMESTAMP WHERE id = :id AND supprime_le IS NULL'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    // ----- Corbeille -----

    // Clients supprimés (logiquement), du plus récemment supprimé au plus ancien.
    public function corbeille()
    {
        return $this->pdo->query(
            'SELECT c.id, c.nom, c.email, c.telephone, c.supprime_le,
                    (SELECT COUNT(*) FROM commandes WHERE client_id = c.id) AS nombre_commandes
             FROM clients c WHERE c.supprime_le IS NOT NULL ORDER BY c.supprime_le DESC, c.id DESC'
        )->fetchAll();
    }

    // Remet un client supprimé dans la liste. Ses commandes n'ont jamais été touchées :
    // la suppression logique les garde intactes, il n'y a donc rien d'autre à restaurer.
    public function restaurer($id)
    {
        $requete = $this->pdo->prepare('UPDATE clients SET supprime_le = NULL WHERE id = :id AND supprime_le IS NOT NULL');
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    // Efface la ligne pour de bon, seulement depuis la corbeille et seulement si aucune commande
    // ne s'y rattache (sinon l'historique des ventes perdrait son client).
    // Retourne true, ou un message d'erreur.
    public function supprimerDefinitivement($id)
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM clients WHERE id = :id AND supprime_le IS NOT NULL');
        $requete->execute(['id' => $id]);
        if ($requete->fetchColumn() == 0) {
            return 'Ce client n’est pas dans la corbeille.';
        }
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM commandes WHERE client_id = :id');
        $requete->execute(['id' => $id]);
        if ($requete->fetchColumn() > 0) {
            return 'Ce client a des commandes : il reste dans la corbeille pour conserver l’historique des ventes.';
        }
        $this->pdo->prepare('DELETE FROM clients WHERE id = :id')->execute(['id' => $id]);
        return true;
    }

    // Clients ajoutés pendant le mois en cours.
    public function nombreCeMois()
    {
        $requete = $this->pdo->query(
            "SELECT COUNT(*) FROM clients WHERE supprime_le IS NULL AND strftime('%Y-%m', cree_le) = strftime('%Y-%m', 'now')"
        );
        return (int) $requete->fetchColumn();
    }

    public function nombreActifs()
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM clients WHERE supprime_le IS NULL')->fetchColumn();
    }
}
