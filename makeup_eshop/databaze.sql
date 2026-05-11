-- ============================================
-- Makeup E-shop - Databáze
-- ============================================

CREATE DATABASE IF NOT EXISTS makeup_eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE makeup_eshop;

-- Tabulka kategorií
CREATE TABLE kategorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazev VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE
);

-- Tabulka produktů
CREATE TABLE produkty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazev VARCHAR(100) NOT NULL,
    znacka VARCHAR(100) NOT NULL,
    popis TEXT,
    cena DECIMAL(10,2) NOT NULL,
    emoji VARCHAR(10),
    kategorie_id INT NOT NULL,
    sklad INT DEFAULT 0,
    FOREIGN KEY (kategorie_id) REFERENCES kategorie(id)
);

-- Tabulka uživatelů
CREATE TABLE uzivatele (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    heslo VARCHAR(255) NOT NULL,
    jmeno VARCHAR(100),
    datum_registrace DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabulka objednávek
CREATE TABLE objednavky (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uzivatel_id INT,
    celkova_cena DECIMAL(10,2) NOT NULL,
    datum DATETIME DEFAULT CURRENT_TIMESTAMP,
    stav ENUM('nova','zpracovana','odeslana','dorucena') DEFAULT 'nova',
    FOREIGN KEY (uzivatel_id) REFERENCES uzivatele(id)
);

-- Tabulka položek objednávky
CREATE TABLE objednavka_polozky (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objednavka_id INT NOT NULL,
    produkt_id INT NOT NULL,
    mnozstvi INT NOT NULL,
    cena_za_kus DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (objednavka_id) REFERENCES objednavky(id),
    FOREIGN KEY (produkt_id) REFERENCES produkty(id)
);

-- ============================================
-- Vzorová data
-- ============================================

INSERT INTO kategorie (nazev, slug) VALUES
('Rty', 'rty'),
('Oči', 'oci'),
('Pleť', 'plet'),
('Tvářenka', 'tvar');

INSERT INTO produkty (nazev, znacka, popis, cena, emoji, kategorie_id, sklad) VALUES
('Matná rtěnka Ruby Woo', 'MAC', 'Klasická matná rtěnka v ikonickém červeném odstínu. Dlouhotrvající formule.', 399.00, '💄', 1, 25),
('Lesk na rty Pillow Talk', 'Charlotte Tilbury', 'Hydratační lesk s jemným růžovým odstínem. Přirozeně zvětšuje rty.', 599.00, '✨', 1, 18),
('Konturovací tužka', 'NYX', 'Tužka na konturování rtů. Dlouhotrvající a snadno aplikovatelná.', 199.00, '🖊️', 1, 40),
('Řasenka Lash Sensational', 'Maybelline', 'Objemová řasenka pro dramaticky dlouhé a husté řasy.', 279.00, '🪄', 2, 30),
('Oční linker', 'L\'Oréal', 'Precizní oční linker s tenkým štětečkem. Voděodolný.', 249.00, '🖋️', 2, 22),
('Oční stíny Naked3', 'Urban Decay', 'Paleta 12 růžových a neutrálních odstínů. Vysoce pigmentované.', 890.00, '🎨', 2, 12),
('Primer na obličej', 'Smashbox', 'Sjednocující primer pro dlouhotrvající make-up. Minimalizuje póry.', 649.00, '🧴', 3, 15),
('Foundation Pro Filt\'r', 'Fenty Beauty', 'Lehký matný make-up v 40 odstínech. Plné pokrytí.', 799.00, '🪞', 3, 20),
('Korektor Radiant Creamy', 'NARS', 'Hydratační korektor pro přirozený vzhled. Kryt střední až plný.', 549.00, '🫧', 3, 28),
('Tvářenka Peachy', 'Benefit', 'Jemná tvářenka v broskvovém odstínu pro přirozený zdravý vzhled.', 699.00, '🍑', 4, 16),
('Bronzer Chocolate Soleil', 'Too Faced', 'Matný bronzer s vůní kakaa. Vytváří přirozené opálení.', 749.00, '☀️', 4, 14),
('Highlighter Shimmering Skin', 'Becca', 'Jemný highlighter pro oslnivé rozjasnění. Vhodný pro všechny tóny pleti.', 599.00, '⭐', 4, 19);
