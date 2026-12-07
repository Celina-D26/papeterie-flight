INSERT OR IGNORE INTO utilisateurs (nom, email, mot_de_passe_hash, role) VALUES
    ('Gestionnaire Démo', 'gestionnaire@papeterie.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llR8M8Q1Q0', 'gestionnaire'),
    ('Utilisateur Démo', 'utilisateur@papeterie.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llR8M8Q1Q0', 'utilisateur');

INSERT OR IGNORE INTO categories (nom) VALUES
    ('Papier et cahiers'),
    ('Écriture'),
    ('Fournitures de bureau');

INSERT OR IGNORE INTO clients (id, nom, telephone, email, adresse) VALUES
    (1, 'Client Démo', '+261 34 00 000 00', 'client@papeterie.test', 'Antananarivo');

INSERT INTO produits (categorie_id, nom, prix, stock)
SELECT id, 'Cahier 200 pages', 8000, 30 FROM categories WHERE nom = 'Papier et cahiers'
AND NOT EXISTS (SELECT 1 FROM produits WHERE nom = 'Cahier 200 pages');
INSERT INTO produits (categorie_id, nom, prix, stock)
SELECT id, 'Stylo bleu', 1500, 100 FROM categories WHERE nom = 'Écriture'
AND NOT EXISTS (SELECT 1 FROM produits WHERE nom = 'Stylo bleu');
