<?php
// Accès aux tables "commandes" et "lignes_commande".

class Commande
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Les clients proposés dans les filtres et le formulaire.
    public function clients()
    {
        return $this->pdo->query('SELECT id, nom FROM clients WHERE supprime_le IS NULL ORDER BY nom')->fetchAll();
    }

    // Les produits qu'on peut encore vendre (stock supérieur à 0).
    public function produitsDisponibles()
    {
        return $this->pdo->query(
            'SELECT id, nom, prix, stock FROM produits WHERE supprime_le IS NULL AND stock > 0 ORDER BY nom'
        )->fetchAll();
    }

    // Condition SQL qui limite les commandes à une personne (vide pour le gestionnaire, qui voit tout).
    private function seulementLesMiennes($utilisateurId)
    {
        if ($utilisateurId === null) {
            return '';
        }
        return ' AND commandes.utilisateur_id = ' . (int) $utilisateurId;
    }

    public function nombreEnCours($utilisateurId = null)
    {
        $sql = "SELECT COUNT(*) FROM commandes WHERE statut = 'en_cours'" . $this->seulementLesMiennes($utilisateurId);
        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    // Commandes en cours reçues aujourd'hui (« à préparer aujourd'hui »).
    public function nombreEnCoursAujourdhui($utilisateurId = null)
    {
        $requete = $this->pdo->query(
            "SELECT COUNT(*) FROM commandes WHERE statut = 'en_cours' AND date(cree_le) = date('now')"
            . $this->seulementLesMiennes($utilisateurId)
        );
        return (int) $requete->fetchColumn();
    }

    // Chiffre d'affaires des commandes créées depuis la date donnée et actuellement payées.
    public function chiffreAffaires($dateDebut, $utilisateurId = null)
    {
        $sql = "SELECT COALESCE(SUM(l.quantite * l.prix_unitaire), 0)
                FROM commandes c
                JOIN lignes_commande l ON l.commande_id = c.id
                WHERE c.statut = 'payee' AND date(c.cree_le) >= :debut";
        if ($utilisateurId !== null) {
            $sql .= ' AND c.utilisateur_id = :utilisateur';
        }

        $requete = $this->pdo->prepare($sql);
        $parametres = ['debut' => $dateDebut];
        if ($utilisateurId !== null) {
            $parametres['utilisateur'] = (int) $utilisateurId;
        }
        $requete->execute($parametres);
        return (int) $requete->fetchColumn();
    }

    // Retourne une page de commandes : ['elements' => [...], 'total' => nombre].
    // $utilisateurId : si on le donne, on ne voit que les commandes de cette personne.
    public function page($page, $taillePage, $recherche, $statut, $clientId, $dateDebut, $utilisateurId = null)
    {
        $conditions = '1 = 1';
        $parametres = [];

        if ($recherche !== '') {
            $conditions .= ' AND (CAST(c.id AS TEXT) LIKE :recherche OR cl.nom LIKE :recherche)';
            $parametres['recherche'] = '%' . $recherche . '%';
        }
        if (in_array($statut, ['en_cours', 'payee', 'annulee'])) {
            $conditions .= ' AND c.statut = :statut';
            $parametres['statut'] = $statut;
        }
        if ($clientId > 0) {
            $conditions .= ' AND c.client_id = :client';
            $parametres['client'] = $clientId;
        }
        if ($dateDebut !== '') {
            $conditions .= ' AND date(c.cree_le) >= :debut';
            $parametres['debut'] = $dateDebut;
        }
        if ($utilisateurId !== null) {
            $conditions .= ' AND c.utilisateur_id = :utilisateur';
            $parametres['utilisateur'] = $utilisateurId;
        }

        $requete = $this->pdo->prepare(
            'SELECT COUNT(*) FROM commandes c JOIN clients cl ON cl.id = c.client_id WHERE ' . $conditions
        );
        $requete->execute($parametres);
        $total = (int) $requete->fetchColumn();

        $sql = 'SELECT c.id, c.statut, c.cree_le, cl.nom AS client,
                       COUNT(l.id) AS lignes,
                       COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
                FROM commandes c
                JOIN clients cl ON cl.id = c.client_id
                LEFT JOIN lignes_commande l ON l.commande_id = c.id
                WHERE ' . $conditions . '
                GROUP BY c.id
                ORDER BY c.cree_le DESC, c.id DESC
                LIMIT ' . (int) $taillePage . ' OFFSET ' . (int) (($page - 1) * $taillePage);
        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);

        return ['elements' => $requete->fetchAll(), 'total' => $total];
    }

    // Les dernières commandes (pour le tableau de bord).
    public function recentes($nombre, $utilisateurId = null)
    {
        $sql = 'SELECT c.id, c.statut, c.cree_le, cl.nom AS client,
                       COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
                FROM commandes c
                JOIN clients cl ON cl.id = c.client_id
                LEFT JOIN lignes_commande l ON l.commande_id = c.id
                WHERE 1 = 1' . str_replace('commandes.', 'c.', $this->seulementLesMiennes($utilisateurId)) . '
                GROUP BY c.id
                ORDER BY c.cree_le DESC, c.id DESC
                LIMIT ' . (int) $nombre;
        return $this->pdo->query($sql)->fetchAll();
    }

    // Nombre de commandes sur les X derniers jours, regroupé par semaine (pour le graphique).
    // Exemple : parJour(42) donne 6 barres S1 à S6. Retourne une liste de ['label' => ..., 'valeur' => ...].
    public function parJour($jours, $utilisateurId = null)
    {
        $debut = date('Y-m-d', strtotime('-' . ($jours - 1) . ' days'));

        $requete = $this->pdo->prepare(
            'SELECT date(cree_le) AS jour, COUNT(*) AS nombre FROM commandes
             WHERE date(cree_le) >= :debut' . str_replace('commandes.', '', $this->seulementLesMiennes($utilisateurId)) . '
             GROUP BY date(cree_le)'
        );
        $requete->execute(['debut' => $debut]);
        $nombreParJour = [];
        foreach ($requete->fetchAll() as $ligne) {
            $nombreParJour[$ligne['jour']] = (int) $ligne['nombre'];
        }

        // Une barre par groupe de 7 jours.
        $barres = [];
        for ($i = 0; $i < $jours; $i++) {
            $temps = strtotime($debut . ' +' . $i . ' days');
            $numero = intdiv($i, 7);
            if (!isset($barres[$numero])) {
                $barres[$numero] = ['label' => 'S' . ($numero + 1), 'valeur' => 0];
            }
            $barres[$numero]['valeur'] += $nombreParJour[date('Y-m-d', $temps)] ?? 0;
        }
        return array_values($barres);
    }

    // Retourne une commande avec ses lignes et son total (null si introuvable).
    public function trouver($id, $utilisateurId = null)
    {
        $sql = 'SELECT c.id, c.statut, c.cree_le, cl.id AS client_id, cl.nom AS client, u.nom AS utilisateur
                FROM commandes c
                JOIN clients cl ON cl.id = c.client_id
                JOIN utilisateurs u ON u.id = c.utilisateur_id
                WHERE c.id = :id';
        $parametres = ['id' => $id];
        if ($utilisateurId !== null) {
            $sql .= ' AND c.utilisateur_id = :utilisateur';
            $parametres['utilisateur'] = $utilisateurId;
        }

        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);
        $commande = $requete->fetch();
        if (!$commande) {
            return null;
        }

        $requete = $this->pdo->prepare(
            'SELECT p.nom, l.quantite, l.prix_unitaire, (l.quantite * l.prix_unitaire) AS total
             FROM lignes_commande l
             JOIN produits p ON p.id = l.produit_id
             WHERE l.commande_id = :id
             ORDER BY p.nom'
        );
        $requete->execute(['id' => $id]);
        $commande['lignes'] = $requete->fetchAll();
        $commande['total'] = array_sum(array_column($commande['lignes'], 'total'));

        return $commande;
    }

    // Enregistre une commande et retire les quantités du stock.
    // $lignes : liste de ['produit_id' => ..., 'quantite' => ...].
    // Lance une Exception (avec un message lisible) si quelque chose ne va pas.
    public function creer($clientId, $utilisateurId, $lignes)
    {
        if ($lignes === []) {
            throw new Exception('Ajoute au moins un article à la commande.');
        }

        // La transaction annule tout si une des étapes échoue.
        $this->pdo->beginTransaction();

        try {
            $requete = $this->pdo->prepare('SELECT COUNT(*) FROM clients WHERE id = :id AND supprime_le IS NULL');
            $requete->execute(['id' => $clientId]);
            if ($requete->fetchColumn() == 0) {
                throw new Exception('Choisis un client valide.');
            }

            $requete = $this->pdo->prepare(
                "INSERT INTO commandes (client_id, utilisateur_id, statut) VALUES (:client, :utilisateur, 'en_cours')"
            );
            $requete->execute(['client' => $clientId, 'utilisateur' => $utilisateurId]);
            $commandeId = (int) $this->pdo->lastInsertId();

            foreach ($lignes as $ligne) {
                $requete = $this->pdo->prepare('SELECT nom, prix, stock FROM produits WHERE id = :id AND supprime_le IS NULL');
                $requete->execute(['id' => $ligne['produit_id']]);
                $produit = $requete->fetch();

                if (!$produit) {
                    throw new Exception('Un produit choisi n’est plus disponible.');
                }
                if ($ligne['quantite'] > $produit['stock']) {
                    throw new Exception('Le stock est insuffisant pour « ' . $produit['nom'] . ' ».');
                }

                $requete = $this->pdo->prepare('UPDATE produits SET stock = stock - :quantite WHERE id = :id');
                $requete->execute(['quantite' => $ligne['quantite'], 'id' => $ligne['produit_id']]);

                // On copie le prix du moment dans la ligne : il ne changera plus.
                $requete = $this->pdo->prepare(
                    'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
                     VALUES (:commande, :produit, :quantite, :prix)'
                );
                $requete->execute([
                    'commande' => $commandeId,
                    'produit' => $ligne['produit_id'],
                    'quantite' => $ligne['quantite'],
                    'prix' => $produit['prix'],
                ]);
            }

            $this->pdo->commit();
            return $commandeId;
        } catch (Exception $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }
    }

    // Marque une commande "en cours" comme payée ou annulée.
    // Une commande annulée remet ses articles en stock.
    public function changerStatut($id, $nouveauStatut)
    {
        if (!in_array($nouveauStatut, ['payee', 'annulee'])) {
            return false;
        }

        $this->pdo->beginTransaction();

        try {
            // Premier ordre de la transaction : il prend le verrou d'écriture.
            // Il ne change que les commandes encore "en_cours" : une seule
            // requête peut donc gagner, les autres voient 0 ligne modifiée.
            $requete = $this->pdo->prepare("UPDATE commandes SET statut = :statut WHERE id = :id AND statut = 'en_cours'");
            $requete->execute(['statut' => $nouveauStatut, 'id' => $id]);
            if ($requete->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            if ($nouveauStatut === 'annulee') {
                $requete = $this->pdo->prepare('SELECT produit_id, quantite FROM lignes_commande WHERE commande_id = :id');
                $requete->execute(['id' => $id]);
                foreach ($requete->fetchAll() as $ligne) {
                    $remise = $this->pdo->prepare('UPDATE produits SET stock = stock + :quantite WHERE id = :produit');
                    $remise->execute(['quantite' => $ligne['quantite'], 'produit' => $ligne['produit_id']]);
                }
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $erreur) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $erreur;
        }
    }
}
