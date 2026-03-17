-- =============================================
-- BoutiqueXO — Database Setup
-- Run this file once to create & populate the DB
-- =============================================

CREATE DATABASE IF NOT EXISTS boutique_ligne CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boutique_ligne;

-- ── Tables ──────────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS categories (
    id        INT PRIMARY KEY AUTO_INCREMENT,
    nom       VARCHAR(100) NOT NULL,
    parent_id INT,
    FOREIGN KEY (parent_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS produits (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    nom         VARCHAR(200) NOT NULL,
    description TEXT,
    prix        DECIMAL(10,2) NOT NULL,
    stock       INT DEFAULT 0,
    categorie_id INT,
    image       VARCHAR(255),
    date_ajout  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS clients (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    nom          VARCHAR(100) NOT NULL,
    email        VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    adresse      TEXT,
    telephone    VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS commandes (
    id             INT PRIMARY KEY AUTO_INCREMENT,
    client_id      INT,
    total          DECIMAL(10,2) NOT NULL,
    statut         ENUM('en_attente','payee','expediee','livree') DEFAULT 'en_attente',
    date_commande  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id)
);

CREATE TABLE IF NOT EXISTS lignes_commande (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    commande_id  INT,
    produit_id   INT,
    quantite     INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id)  REFERENCES produits(id)
);

-- ── Sample Data ──────────────────────────────────────────────────────────────

INSERT INTO categories (nom) VALUES
    ('Vêtements'),
    ('Électronique'),
    ('Maison & Déco'),
    ('Sport'),
    ('Accessoires');

INSERT INTO produits (nom, description, prix, stock, categorie_id) VALUES
    ('T-shirt classique blanc',   'T-shirt en coton 100% bio, coupe droite.',         129.00, 50, 1),
    ('Jean slim bleu',            'Jean slim taille haute, tissu stretch confort.',    349.00, 30, 1),
    ('Casque Bluetooth Pro',      'Son haute fidélité, autonomie 40h, ANC intégré.',  899.00, 15, 2),
    ('Écouteurs sans fil',        'Petits et légers, qualité audio premium.',         299.00, 25, 2),
    ('Vase en céramique',         'Vase artisanal fait main, hauteur 25cm.',           189.00,  8, 3),
    ('Bougie parfumée — Ambre',   'Parfum boisé et chaud, 45h de combustion.',         79.00, 40, 3),
    ('Tapis de yoga 6mm',         'Antidérapant, écologique, largeur 60cm.',          199.00, 20, 4),
    ('Gourde inox 750ml',         'Maintient chaud 12h / froid 24h.',                 149.00,  5, 4),
    ('Ceinture cuir brun',        'Cuir véritable, boucle argentée, taille réglable.',159.00, 12, 5),
    ('Portefeuille slim noir',    'Ultra-fin, 6 emplacements carte, RFID.',            99.00, 18, 5);

-- Sample client (password: password123)
INSERT INTO clients (nom, email, mot_de_passe, adresse, telephone) VALUES
    ('Ahmed Benali', 'ahmed@example.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     '12 Rue Mohammed V, Casablanca 20000', '+212 6 12 34 56 78');
