-- Données de démonstration, ajoutées une seule fois quand la base est vide.
-- Mot de passe des trois comptes : PapeterieDemo!2026

INSERT INTO utilisateurs (id, nom, email, mot_de_passe_hash, role, email_verifie_le) VALUES
    (1, 'Hery Rakoto', 'gestionnaire@papeterie.test', '$2y$10$J7XkqYwe6Dxh9q8fusDJ3eS9eMr4r3yuh4g3D6213pwzZr.4A.khe', 'gestionnaire', CURRENT_TIMESTAMP),
    (2, 'Voahangy Rasoanaivo', 'utilisateur@papeterie.test', '$2y$10$J7XkqYwe6Dxh9q8fusDJ3eS9eMr4r3yuh4g3D6213pwzZr.4A.khe', 'utilisateur', CURRENT_TIMESTAMP),
    (3, 'Administrateur Démo', 'admin@papeterie.test', '$2y$10$J7XkqYwe6Dxh9q8fusDJ3eS9eMr4r3yuh4g3D6213pwzZr.4A.khe', 'administrateur', CURRENT_TIMESTAMP);

INSERT INTO categories (id, nom) VALUES
    (1, 'Cahiers'),
    (2, 'Écriture'),
    (3, 'Papier'),
    (4, 'Classement'),
    (5, 'Bureau');

INSERT INTO clients (id, nom, telephone, email, adresse, cree_le) VALUES
    (1, 'Librairie Soa', '034 12 345 67', 'contact@librairiesoa.mg', 'Lot IVB 12, Analakely, Antananarivo 101', '2025-03-12 09:00:00'),
    (2, 'École Les Mimosas', '032 45 678 90', 'secretariat@mimosas.mg', 'Route d’Ivato, Antananarivo', '2025-05-02 09:00:00'),
    (3, 'Cabinet Ravelo', '033 98 765 43', 'ravelo@cabinet.mg', 'Immeuble Kanto, Ankorondrano', '2025-08-20 09:00:00'),
    (4, 'Hôtel Ankorondrano', '034 55 210 08', 'achats@hotelank.mg', 'Ankorondrano, Antananarivo', '2025-09-15 09:00:00'),
    (5, 'Mamy Randria', '032 11 223 34', 'mamy.randria@exemple.mg', 'Isotry, Antananarivo', '2026-01-10 09:00:00'),
    (6, 'Association Tsiky', NULL, 'tsiky@asso.mg', NULL, '2026-02-18 09:00:00'),
    (7, 'Imprimerie Fanilo', '034 77 100 20', 'fanilo@imprimerie.mg', 'Tsaralalana, Antananarivo', '2026-04-01 09:00:00'),
    (8, 'Collège Saint-Michel', '032 02 456 78', 'econome@saintmichel.mg', 'Ambohijatovo, Antananarivo', '2026-06-07 09:00:00');

INSERT INTO produits (id, categorie_id, nom, prix, stock) VALUES
    (1, 1, 'Cahier A4 96 pages', 3500, 240),
    (2, 2, 'Stylo bille bleu (boîte de 50)', 18000, 6),
    (3, 3, 'Ramette papier A4 80 g', 16500, 58),
    (4, 4, 'Classeur levier dos 80', 7200, 4),
    (5, 2, 'Marqueur effaçable noir', 2800, 112),
    (6, 5, 'Agrafeuse métal 24/6', 12500, 14),
    (7, 1, 'Cahier 200 pages', 8000, 30),
    (8, 2, 'Crayon HB (boîte de 12)', 4500, 75),
    (9, 4, 'Chemise cartonnée', 1200, 300),
    (10, 5, 'Ruban adhésif transparent', 1800, 9);

INSERT INTO commandes (id, client_id, utilisateur_id, statut, cree_le) VALUES
    (1, 1, 1, 'payee',    datetime('now', '-26 days')),
    (2, 2, 2, 'payee',    datetime('now', '-22 days')),
    (3, 3, 1, 'annulee',  datetime('now', '-19 days')),
    (4, 4, 2, 'payee',    datetime('now', '-15 days')),
    (5, 5, 1, 'payee',    datetime('now', '-12 days')),
    (6, 6, 2, 'payee',    datetime('now', '-9 days')),
    (7, 1, 1, 'payee',    datetime('now', '-6 days')),
    (8, 7, 2, 'payee',    datetime('now', '-5 days')),
    (9, 2, 1, 'en_cours', datetime('now', '-4 days')),
    (10, 3, 2, 'en_cours', datetime('now', '-3 days')),
    (11, 4, 1, 'annulee', datetime('now', '-2 days')),
    (12, 1, 2, 'en_cours', datetime('now', '-1 days')),
    (13, 8, 1, 'en_cours', datetime('now')),
    (14, 2, 1, 'payee',   datetime('now', '-40 days')),
    (15, 6, 2, 'payee',   datetime('now', '-36 days')),
    (16, 5, 1, 'payee',   datetime('now', '-33 days')),
    (17, 7, 2, 'payee',   datetime('now', '-31 days'));

INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES
    (1, 1, 10, 3500), (1, 5, 4, 2800),
    (2, 3, 6, 16500), (2, 1, 20, 3500),
    (3, 6, 2, 12500),
    (4, 2, 3, 18000), (4, 9, 50, 1200),
    (5, 7, 2, 8000),
    (6, 8, 6, 4500), (6, 1, 12, 3500),
    (7, 3, 4, 16500), (7, 5, 10, 2800), (7, 1, 20, 3500),
    (8, 4, 5, 7200),
    (9, 3, 10, 16500), (9, 1, 30, 3500),
    (10, 6, 3, 12500), (10, 10, 4, 1800),
    (11, 2, 5, 18000),
    (12, 1, 5, 3500), (12, 2, 1, 18000),
    (13, 3, 3, 16500), (13, 8, 2, 4500),
    (14, 1, 15, 3500), (15, 5, 8, 2800), (16, 9, 40, 1200), (17, 3, 2, 16500);
