CREATE DATABASE IF NOT EXISTS `MiVagoDB`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `MiVagoDB`;

CREATE TABLE `continente` (
  `id_continente` SMALLINT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id_continente`),
  UNIQUE KEY `uq_continente_nome` (`nome`)
) ENGINE=InnoDB;

CREATE TABLE `paese` (
  `id_paese` SMALLINT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(60) NOT NULL,
  `id_continente` SMALLINT NULL,
  PRIMARY KEY (`id_paese`),
  UNIQUE KEY `uq_paese_nome` (`nome`)
) ENGINE=InnoDB;

CREATE TABLE `tipologia_viaggio` (
  `id_tipologia` SMALLINT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id_tipologia`),
  UNIQUE KEY `uq_tipologia_viaggio_nome` (`nome`)
) ENGINE=InnoDB;

CREATE TABLE `utente` (
  `id_utente` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `ruolo` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  `data_registrazione` DATE NOT NULL,
  PRIMARY KEY (`id_utente`),
  UNIQUE KEY `uq_utente_username` (`username`)
) ENGINE=InnoDB;

CREATE TABLE `viaggio` (
  `id_viaggio` INT NOT NULL AUTO_INCREMENT,
  `id_utente` INT NOT NULL,
  `id_tipologia` SMALLINT NOT NULL,
  `id_paese` SMALLINT NOT NULL,
  `titolo` VARCHAR(100) NOT NULL,
  `sintesi` TEXT NOT NULL,
  `racconto` TEXT NOT NULL,
  `data_inizio` DATE NOT NULL,
  `data_fine` DATE NOT NULL,
  `budget_totale` DECIMAL(12,2) NOT NULL,
  `stato` ENUM('in attesa', 'verificato') NOT NULL DEFAULT 'in attesa',
  `data_pubblicazione` DATE NOT NULL,
  `data_modifica` DATE NULL,
  `id_admin_verifica` INT NULL,
  `data_verifica` DATE NULL,
  PRIMARY KEY (`id_viaggio`)
) ENGINE=InnoDB;

CREATE TABLE `tappa` (
  `id_tappa` INT NOT NULL AUTO_INCREMENT,
  `id_viaggio` INT NOT NULL,
  `numero_giorno` SMALLINT NOT NULL,
  `odg` SMALLINT NOT NULL DEFAULT 1,
  `ambito` ENUM('alloggio', 'visita', 'ristorazione') NOT NULL,
  `tipologia` ENUM(
    'mare',
    'montagna',
    'lago',
    'città',
    'albergo',
    'B&B',
    'campeggio',
    'ristorante',
    'baracchino',
    'fast food',
    'extraplanetario',
    'attrazione'
  ) NOT NULL,
  `nome` VARCHAR(100) NOT NULL,
  `località` VARCHAR(100) NOT NULL,
  `descrizione` TEXT NULL,
  `voto` SMALLINT NOT NULL,
  `costo` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id_tappa`)
) ENGINE=InnoDB;

CREATE TABLE `visita` (
  `id_tappa` INT NOT NULL,
  `durata_ore` DOUBLE NOT NULL,
  `consiglio_pratico` TEXT NULL,
  PRIMARY KEY (`id_tappa`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- CHIAVI ESTERNE
-- ---------------------------------------------------------------------

ALTER TABLE `visita`
  ADD CONSTRAINT `fk_tappa_visita`
  FOREIGN KEY (`id_tappa`) REFERENCES `tappa` (`id_tappa`)
  ON DELETE CASCADE;

ALTER TABLE `tappa`
  ADD CONSTRAINT `fk_viaggio_tappa`
  FOREIGN KEY (`id_viaggio`) REFERENCES `viaggio` (`id_viaggio`)
  ON DELETE CASCADE;

ALTER TABLE `viaggio`
  ADD CONSTRAINT `fk_admin_verifica_viaggio`
  FOREIGN KEY (`id_admin_verifica`) REFERENCES `utente` (`id_utente`)
  ON DELETE SET NULL;

ALTER TABLE `viaggio`
  ADD CONSTRAINT `fk_paese_viaggio`
  FOREIGN KEY (`id_paese`) REFERENCES `paese` (`id_paese`);

ALTER TABLE `viaggio`
  ADD CONSTRAINT `fk_tipologia_viaggio_viaggio`
  FOREIGN KEY (`id_tipologia`) REFERENCES `tipologia_viaggio` (`id_tipologia`);

ALTER TABLE `viaggio`
  ADD CONSTRAINT `fk_utente_viaggio`
  FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`)
  ON DELETE CASCADE;

ALTER TABLE `paese`
  ADD CONSTRAINT `fk_continente_paese`
  FOREIGN KEY (`id_continente`) REFERENCES `continente` (`id_continente`);

-- =====================================================================
-- POPOLAMENTO
-- =====================================================================

START TRANSACTION;

-- ---------------------------------------------------------------------
-- 1) CONTINENTE
-- ---------------------------------------------------------------------

INSERT INTO `continente` (`nome`) VALUES
  ('Europa'),
  ('Asia'),
  ('Africa'),
  ('America del Nord'),
  ('America del Sud'),
  ('Oceania');

-- ---------------------------------------------------------------------
-- 2) PAESE (continente risolto per nome con subquery;
--    MariaDB non supporta l'alias di colonne "AS v(nome, continente)")
-- ---------------------------------------------------------------------

INSERT INTO `paese` (`nome`, `id_continente`) VALUES
  ('Italia',   (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Francia',  (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Giappone', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Brasile',  (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud'));

-- ---------------------------------------------------------------------
-- 3) TIPOLOGIA_VIAGGIO
-- ---------------------------------------------------------------------

INSERT INTO `tipologia_viaggio` (`nome`) VALUES
  ('Avventura'),
  ('Relax'),
  ('Culturale'),
  ('Gastronomico'),
  ('Romantico'),
  ('Road Trip'),
  ('Famiglia');

-- ---------------------------------------------------------------------
-- 4) UTENTE
-- Credenziali di prova (Specifiche_Consegna.txt):
--   admin / admin   (ruolo admin)
--   user  / user    (ruolo user)
--   alessandro_rasia_dal_polo / alessandro  (ruolo user)
-- Hash generati con password_hash(..., PASSWORD_DEFAULT) di PHP.
-- ---------------------------------------------------------------------

INSERT INTO `utente` (`username`, `password_hash`, `ruolo`, `data_registrazione`) VALUES
  ('admin',                     '$2y$10$t3p/gKVGPtrQeVFfliSBfOcXnmFt8TuBfqgi7EsUJ4J2SkUcwBg06', 'admin', '2026-01-10'),
  ('user',                      '$2y$10$IrvghKg1wegKzpIhPiUxLu6oaN8wSoT0iOvvBqAgSZdkdXbTbXaY.', 'user',  '2026-02-15'),
  ('alessandro_rasia_dal_polo', '$2y$10$SSVd3hOFWe35zc/UdfQH4eWJUA1VVhfdhVJkmN0x.O8MgIxta2PgC', 'user',  '2026-03-02');

-- ---------------------------------------------------------------------
-- 5) VIAGGIO
-- ---------------------------------------------------------------------

INSERT INTO `viaggio` (
  `id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`,
  `data_pubblicazione`, `data_modifica`, `id_admin_verifica`, `data_verifica`
) VALUES
(
  (SELECT `id_utente`    FROM `utente`            WHERE `username` = 'user'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome`     = 'Romantico'),
  (SELECT `id_paese`     FROM `paese`             WHERE `nome`     = 'Italia'),
  'Tre giorni romantici alle Cinque Terre',
  'Tre giorni di pura passione tra le Cinque Terre.',
  'Siamo partiti in coppia per un fine settimana lungo. Abbiamo dormito in centro, visitato i luoghi principali a piedi e cenato in trattorie tipiche. Consigliamo di prenotare con anticipo e di partire presto la mattina per evitare la folla.',
  '2026-05-10', '2026-05-12', 850.00, 'verificato',
  '2026-05-20', NULL,
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'admin'),
  '2026-05-22'
),
(
  (SELECT `id_utente`    FROM `utente`            WHERE `username` = 'alessandro_rasia_dal_polo'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome`     = 'Avventura'),
  (SELECT `id_paese`     FROM `paese`             WHERE `nome`     = 'Giappone'),
  'Una settimana in Giappone tra città e montagna',
  'Una settimana di svago tra città e montagna.',
  'Una settimana in Giappone divisa tra la vita di Tokyo e le escursioni in montagna. Abbiamo usato i treni per spostarci e dormito in strutture semplici. Il budget comprende volo, alloggi, trasporti e pasti.',
  '2026-09-01', '2026-09-07', 2400.00, 'in attesa',
  '2026-06-01', NULL,
  NULL,
  NULL
);

-- ---------------------------------------------------------------------
-- 6) TAPPA
-- (apostrofo nel testo raddoppiato: 'all''anfiteatro')
-- ---------------------------------------------------------------------

INSERT INTO `tappa` (
  `id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`,
  `nome`, `località`, `descrizione`, `voto`, `costo`
) VALUES
  -- Viaggio 1, giorno 1
  (1, 1, 1, 'alloggio',     'albergo',    'Hotel La Scala',        'Verona',
     'Hotel in centro, colazione inclusa.', 4, 120.00),
  (1, 1, 2, 'visita',       'attrazione', 'Arena di Verona',       'Verona',
     'Visita all''anfiteatro romano.',      5, 15.00),
  (1, 1, 3, 'ristorazione', 'ristorante', 'Trattoria Cara Verona', 'Verona',
     'Cena con piatti tipici veneti.',      4, 35.00),
  -- Viaggio 2, giorno 1
  (2, 1, 1, 'alloggio',     'B&B',        'B&B Shiroyama',         'Tokyo',
     NULL,                                  3, 80.00);

-- ---------------------------------------------------------------------
-- 7) VISITA
-- ---------------------------------------------------------------------

INSERT INTO `visita` (`id_tappa`, `durata_ore`, `consiglio_pratico`) VALUES
  (
    (SELECT `id_tappa` FROM `tappa` WHERE `nome` = 'Arena di Verona'),
    2,
    'Prenota i biglietti online per evitare la coda; meglio al mattino presto.'
  );

COMMIT;
