-- eshop_database.sql
CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE eshop;

CREATE TABLE produkt (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nazev VARCHAR(100) NOT NULL,
  popis TEXT,
  cena DECIMAL(10,2) NOT NULL,
  obrazek VARCHAR(255),
  kategorie VARCHAR(50)
);

CREATE TABLE zakaznik (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jmeno VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  adresa TEXT
);

CREATE TABLE objednavka (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_zakaznik INT NOT NULL,
  datum DATETIME DEFAULT CURRENT_TIMESTAMP,
  stav VARCHAR(20) DEFAULT 'nova',
  FOREIGN KEY (id_zakaznik) REFERENCES zakaznik(id)
);

CREATE TABLE polozka_objednavky (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_objednavky INT NOT NULL,
  id_produktu INT NOT NULL,
  mnozstvi INT NOT NULL,
  cena DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_objednavky) REFERENCES objednavka(id),
  FOREIGN KEY (id_produktu) REFERENCES produkt(id)
);

-- sample data
INSERT INTO produkt (nazev, popis, cena, obrazek, kategorie) VALUES
('Tričko Basic', 'Bavlněné tričko, velikost M', 299.00, 'img/tricko.jpg', 'Oblečení'),
('Kšiltovka', 'Černá kšiltovka s logem', 199.00, 'img/ksiltovka.jpg', 'Doplňky'),
('Hrnek', 'Keramický hrnek 330 ml', 129.00, 'img/hrnek.jpg', 'Dům');
