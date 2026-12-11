PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'utilisateur'
        CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')),
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- Vérification de l'adresse e-mail : date de vérification (NULL = pas vérifiée)
    -- et nouvelle adresse en attente de confirmation (l'ancienne reste utilisée).
    email_verifie_le TEXT,
    email_en_attente TEXT
);

-- Liens de vérification d'e-mail : le jeton n'est jamais stocké en clair (SHA-256).
CREATE TABLE IF NOT EXISTS verifications_email (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    nouvel_email TEXT,
    jeton_hash TEXT NOT NULL UNIQUE,
    expire_le TEXT NOT NULL,
    utilise_le TEXT,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Demandes de réinitialisation du mot de passe. Une ligne par demande, même pour une adresse
-- inconnue (utilisateur_id et jeton_hash NULL) : la réponse du site est identique dans les deux cas
-- et la limite du nombre de demandes s'applique à toutes les adresses. Jeton stocké haché (SHA-256).
CREATE TABLE IF NOT EXISTS reinitialisations_mot_de_passe (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL,
    utilisateur_id INTEGER,
    jeton_hash TEXT UNIQUE,
    expire_le TEXT NOT NULL,
    utilise_le TEXT,
    cree_le TEXT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Journal des actions sensibles (AuditLog du sujet). On n'y écrit JAMAIS de mot de passe ni de jeton.
-- utilisateur_id = qui a agi (NULL pour une connexion échouée ou un visiteur).
-- cible_type / cible_id = ce qui a été touché (client, produit, catégorie, compte).
CREATE TABLE IF NOT EXISTS journal_audit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    cree_le TEXT NOT NULL,
    action TEXT NOT NULL,
    utilisateur_id INTEGER,
    cible_type TEXT,
    cible_id INTEGER,
    details TEXT,
    adresse_ip TEXT,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_journal_audit_cree_le ON journal_audit(cree_le);
CREATE INDEX IF NOT EXISTS idx_journal_audit_action ON journal_audit(action);
CREATE INDEX IF NOT EXISTS idx_journal_audit_utilisateur_id ON journal_audit(utilisateur_id);

-- Préférences de chaque personne (langue de l'interface, notifications par e-mail).
-- Une ligne par personne, créée à la première sauvegarde : sans ligne, valeurs par défaut (fr, notifications activées).
CREATE TABLE IF NOT EXISTS preferences_utilisateur (
    utilisateur_id INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'en')),
    notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0, 1)),
    modifie_le TEXT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT,
    email TEXT,
    adresse TEXT,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    supprime_le TEXT
);

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS produits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    prix INTEGER NOT NULL CHECK (prix >= 0),
    stock INTEGER NOT NULL CHECK (stock >= 0),
    supprime_le TEXT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    utilisateur_id INTEGER NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_cours'
        CHECK (statut IN ('en_cours', 'payee', 'annulee')),
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS lignes_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    produit_id INTEGER NOT NULL,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0),
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE RESTRICT,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
);

-- Historique des changements de statut d'une commande (ancien_statut NULL = création).
CREATE TABLE IF NOT EXISTS historique_statuts_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    ancien_statut TEXT CHECK (ancien_statut IS NULL OR ancien_statut IN ('en_cours', 'payee', 'annulee')),
    nouveau_statut TEXT NOT NULL CHECK (nouveau_statut IN ('en_cours', 'payee', 'annulee')),
    utilisateur_id INTEGER NOT NULL,
    cree_le TEXT NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE RESTRICT,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
);
CREATE INDEX IF NOT EXISTS idx_historique_statuts_commande_id ON historique_statuts_commande(commande_id);

CREATE INDEX IF NOT EXISTS idx_produits_categorie_id ON produits(categorie_id);
CREATE INDEX IF NOT EXISTS idx_commandes_client_id ON commandes(client_id);
CREATE INDEX IF NOT EXISTS idx_commandes_utilisateur_id ON commandes(utilisateur_id);
CREATE INDEX IF NOT EXISTS idx_lignes_commande_commande_id ON lignes_commande(commande_id);
CREATE INDEX IF NOT EXISTS idx_lignes_commande_produit_id ON lignes_commande(produit_id);
