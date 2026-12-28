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

-- 1) CONTINENTE
INSERT INTO `continente` (`nome`) VALUES
  ('Europa'),
  ('Asia'),
  ('Africa'),
  ('America del Nord'),
  ('America del Sud'),
  ('Oceania'),
  ('Arda');

-- 2) PAESE (continente risolto per nome)
INSERT INTO `paese` (`nome`, `id_continente`) VALUES
  ('Afghanistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Albania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Algeria', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Andorra', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Angola', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Antigua e Barbuda', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Arabia Saudita', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Argentina', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Armenia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Australia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Austria', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Azerbaigian', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Bahamas', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Bahrein', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Bangladesh', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Barbados', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Belgio', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Belize', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Benin', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Bhutan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Bielorussia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Bolivia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Bosnia ed Erzegovina', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Botswana', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Brasile', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Brunei', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Bulgaria', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Burkina Faso', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Burundi', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Cambogia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Camerun', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Canada', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Capo Verde', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Cechia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Ciad', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Cile', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Cina', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Cipro', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Città del Vaticano', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Colombia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Comore', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Corea del Nord', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Corea del Sud', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Costa d''Avorio', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Costa Rica', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Croazia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Cuba', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Danimarca', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Dominica', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Ecuador', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Egitto', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('El Salvador', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Emirati Arabi Uniti', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Eritrea', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Estonia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Eswatini', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Etiopia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Figi', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Filippine', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Finlandia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Francia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Gabon', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Gambia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Georgia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Germania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Ghana', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Giamaica', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Giappone', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Gibuti', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Giordania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Grecia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Grenada', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Guatemala', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Guinea', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Guinea-Bissau', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Guinea Equatoriale', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Guyana', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Haiti', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Honduras', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('India', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Indonesia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Iran', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Iraq', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Irlanda', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Islanda', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Isole Marshall', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Isole Salomone', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Israele', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Italia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Kazakistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Kenya', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Kirghizistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Kiribati', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Kuwait', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Laos', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Lesotho', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Lettonia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Libano', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Liberia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Libia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Liechtenstein', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Lituania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Lussemburgo', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Macedonia del Nord', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Madagascar', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Malawi', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Malaysia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Maldive', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Mali', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Malta', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Marocco', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Mauritania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Mauritius', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Messico', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Micronesia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Moldavia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Monaco', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Mongolia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Montenegro', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Mozambico', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Myanmar', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Namibia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Nauru', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Nepal', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Nicaragua', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Niger', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Nigeria', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Norvegia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Nuova Zelanda', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Oman', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Paesi Bassi', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Pakistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Palau', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Palestina', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Panama', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Papua Nuova Guinea', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Paraguay', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Perù', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Polonia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Portogallo', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Qatar', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Regno Unito', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Repubblica Centrafricana', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Repubblica del Congo', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Repubblica Democratica del Congo', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Repubblica Dominicana', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Romania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Ruanda', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Russia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Saint Kitts e Nevis', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Saint Lucia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Saint Vincent e Grenadine', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Samoa', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('San Marino', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('São Tomé e Príncipe', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Senegal', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Serbia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Seychelles', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Sierra Leone', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Singapore', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Siria', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Slovacchia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Slovenia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Somalia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Spagna', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Sri Lanka', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Stati Uniti d''America', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Sudafrica', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Sudan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Sudan del Sud', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Suriname', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Svezia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Svizzera', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Tagikistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Tanzania', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Thailandia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Timor Est', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Togo', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Tonga', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Trinidad e Tobago', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Nord')),
  ('Tunisia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Turchia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Turkmenistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Tuvalu', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Ucraina', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Uganda', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Ungheria', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Europa')),
  ('Uruguay', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Uzbekistan', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Vanuatu', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Oceania')),
  ('Venezuela', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'America del Sud')),
  ('Vietnam', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Yemen', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Asia')),
  ('Zambia', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Zimbabwe', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Africa')),
  ('Eriador', (SELECT `id_continente` FROM `continente` WHERE `nome` = 'Arda'));

-- 3) TIPOLOGIA_VIAGGIO
INSERT INTO `tipologia_viaggio` (`nome`) VALUES
  ('Avventura'),
  ('Relax'),
  ('Culturale'),
  ('Gastronomico'),
  ('Romantico'),
  ('Road Trip'),
  ('Famiglia');

-- 4) UTENTE (hash bcrypt compatibili con password_verify() di PHP)
INSERT INTO `utente` (`username`, `password_hash`, `ruolo`, `data_registrazione`) VALUES
  ('admin', '$2y$10$LGb4uT60KLuaxbiWoEc6oui3kKvLke9xNoZ1BD7y7Ll.X89Qhp2uq', 'admin', '2026-01-10'),
  ('user', '$2y$10$h8yZxhGflD58nZrzgnZPUO8HhWTDw.0IgUyoNsnUEIqRuH/.RpVQG', 'user', '2026-02-15'),
  ('user2', '$2y$10$2OBC3PXGFsqOCcIxpKmhI.PTOYZqRIU2lPI.DljVHy.BBNaZei.S2', 'user', '2026-03-02');

-- 5) VIAGGIO (ogni INSERT salva l'id generato in una variabile @vN)
INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Romantico'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Italia'),
  'Weekend romantico a Verona', 'Tre giorni di pura passione nella città di Romeo e Giulietta.', 'Siamo partiti in coppia per un fine settimana lungo. Abbiamo dormito in centro, visitato i luoghi principali a piedi e cenato in trattorie tipiche. Consigliamo di prenotare con anticipo.',
  '2026-05-10', '2026-05-12', 850.00, 'verificato', '2026-05-20', NULL,
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'admin'), '2026-05-22'
);
SET @v1 = LAST_INSERT_ID();

INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user2'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Avventura'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Giappone'),
  'Una settimana in Giappone tra città e montagna', 'Una settimana di svago tra Tokyo e le montagne.', 'Una settimana divisa tra la vita di Tokyo e le escursioni in montagna. Treni per gli spostamenti, alloggi semplici. Il budget comprende volo, alloggi, trasporti e pasti.',
  '2026-09-01', '2026-09-07', 2400.00, 'in attesa', '2026-06-01', NULL,
  NULL, NULL
);
SET @v2 = LAST_INSERT_ID();

INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Gastronomico'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Francia'),
  'Tour dei sapori in Provenza', 'Quattro giorni tra mercati, formaggi e vino.', 'Itinerario pensato per mangiare bene: mercati locali la mattina, cene in bistrot la sera. Meglio andare in primavera.',
  '2026-04-03', '2026-04-06', 1200.00, 'in attesa', '2026-04-15', NULL,
  NULL, NULL
);
SET @v3 = LAST_INSERT_ID();

INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user2'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Famiglia'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Francia'),
  'Musei mezzi corazzati di Saumur', 'Esperienza tra le macchine che hanno fatto la storia d''Europa', 'Esperienza in giornata nel museo storico di mezzi corazzati più grande del paese. Una passeggiata tra reperti storici dalla prima guerra mondiale agli anni ''90.',
  '2024-06-22', '2024-06-22', 40.00, 'verificato', '2024-06-30', NULL,
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'admin'), '2024-07-02'
);
SET @v4 = LAST_INSERT_ID();

INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Road Trip'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Italia'),
  'Route in Val Codera', 'Cammino di 4 giorni nella valle allpina in provincia di Sondrio', 'Dopo che nostro figlio ci ha raccontato il suo campo scout in questa fantastica valle, io e mia moglie e due altri nostri amici abbiamo deciso di provare noi stessi il cammino. Muniti di due tende, diversi cambi e molta, ma molta acqua ci siamo messi in marcia!',
  '2025-08-12', '2025-08-16', 110.00, 'in attesa', '2024-08-20', NULL,
  NULL, NULL
);
SET @v5 = LAST_INSERT_ID();

INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user2'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Famiglia'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Germania'),
  'Viaggio in Baviera', 'Viaggio tra le campagne della Baviera e Monaco', 'Abbiamo deciso questo viaggio perché di famiglia non siamo mai usciti dall''Italia. Abbiamo visitato la campagna Bavarese con i suoi borghi e gli innumerevoli castelli. Abbiamo poi deciso di spendere qualche giorno a Monaco per visitare la città, a mio avviso magnifica.',
  '2026-06-10', '2026-06-16', 3000.00, 'in attesa', '2026-07-15', NULL,
  NULL, NULL
);
SET @v6 = LAST_INSERT_ID();

INSERT INTO `viaggio` (`id_utente`, `id_tipologia`, `id_paese`, `titolo`, `sintesi`, `racconto`,
  `data_inizio`, `data_fine`, `budget_totale`, `stato`, `data_pubblicazione`, `data_modifica`,
  `id_admin_verifica`, `data_verifica`) VALUES (
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'user'),
  (SELECT `id_tipologia` FROM `tipologia_viaggio` WHERE `nome` = 'Relax'),
  (SELECT `id_paese` FROM `paese` WHERE `nome` = 'Marocco'),
  'Viaggio Relax nelle coste del marocco', '4 giorni di relax nelle coste di Rabat', 'Io e mio marito abbiamo prenotato questo viaggio qualche anno fa per il nostro quinto anniversario. I voli erano super economici e il mare cristallino.',
  '2026-08-05', '2026-08-09', 2600.00, 'verificato', '2026-09-10', NULL,
  (SELECT `id_utente` FROM `utente` WHERE `username` = 'admin'), '2026-09-11'
);
SET @v7 = LAST_INSERT_ID();

-- 6) TAPPA (ogni INSERT salva l'id generato in una variabile @tN)
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v1, 1, 1, 'alloggio', 'albergo', 'Hotel La Scala', 'Verona', 'Hotel in centro, colazione inclusa.', 4, 120.00);
SET @t1 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v1, 1, 2, 'visita', 'attrazione', 'Arena di Verona', 'Verona', 'Visita all''anfiteatro romano.', 5, 15.00);
SET @t2 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v1, 1, 3, 'ristorazione', 'ristorante', 'Trattoria Cara Verona', 'Verona', 'Cena con piatti tipici veneti.', 4, 35.00);
SET @t3 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v2, 1, 1, 'alloggio', 'B&B', 'B&B Shiroyama', 'Tokyo', NULL, 3, 80.00);
SET @t4 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v2, 2, 1, 'visita', 'montagna', 'Salita al Monte Fuji', 'Fujiyoshida', 'Escursione con guida, vista spettacolare all''alba.', 5, 40.00);
SET @t5 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v4, 1, 1, 'visita', 'attrazione', 'Museo dei Blindati di Saumur', 'Saumur', 'Visita museo dei blindati.', 5, 33.00);
SET @t6 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v5, 1, 1, 'alloggio', 'campeggio', 'Base Scout "La Centralina"', 'Val Codera', 'Storica base scout fornita di posti tenda e torrente', 4, 0.00);
SET @t7 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v5, 2, 1, 'alloggio', 'campeggio', 'Alpeggio Averta', 'Val Codera', 'Alpeggio a strampiombo sulla valle', 5, 0.00);
SET @t8 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v5, 3, 1, 'alloggio', 'campeggio', 'Rifugio Omio', 'Val Masino', 'Rifugio alpino 2.100 mslm', 4, 40.00);
SET @t9 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v5, 4, 1, 'alloggio', 'campeggio', 'San Martino (SO)', 'Val Masino', 'Paese in Val Masino con tratta bus fino a Colico', 3, 60.00);
SET @t10 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 1, 1, 'alloggio', 'B&B', 'my Hostel Fussen', 'Fussen', 'Ottimo B&B per 5 persone a pochi passi dal centro. Proprietari gentili e disponibili', 4, 120.00);
SET @t11 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 1, 2, 'visita', 'montagna', 'Bergwaldpfad', 'Fussen', 'Sentiero con ponte tibetano e passaggio di confine', 4, 0.00);
SET @t12 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 1, 3, 'ristorazione', 'ristorante', 'Eisen Schmidt', 'Fussen', 'Ristorante Bavarese-Pizzeria', 3, 22.00);
SET @t13 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 2, 1, 'visita', 'attrazione', 'Museo dei Re Bavaresi', 'Hohenschwangau', 'Museo sulla storia dei sovrani della Bavaria', 3, 14.50);
SET @t14 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 2, 2, 'visita', 'attrazione', 'Castello di Neuschwanstein', 'Hohenschwangau', 'Antico castello bavarese, ispirazione per il castello Disney', 5, 63.00);
SET @t15 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 2, 3, 'ristorazione', 'ristorante', 'Beim Olivenbauer', 'Fussen', 'Ristorante tedesco tipico', 4, 25.00);
SET @t16 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 3, 1, 'visita', 'attrazione', 'Castello di Schloss', 'Fussen', 'Castello di fussen arroccato sulla collinetta', 3, 0.00);
SET @t17 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 3, 2, 'visita', 'città', 'Visita centro di Fussen', 'Fussen', 'Visita del centro e bancarelle del mercato', 4, 0.00);
SET @t18 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 4, 1, 'alloggio', 'albergo', 'Apartmenthaus International', 'Monaco di Baviera', 'Appartamenti in periferia', 4, 45.00);
SET @t19 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 4, 2, 'ristorazione', 'ristorante', 'Trattoria Bellini', 'Monaco di Baviera', 'Ristorante "Italiano"', 2, 30.00);
SET @t20 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 4, 3, 'visita', 'città', 'Visita centro di Monaco', 'Monaco di Baviera', 'Visita al centro di Monaco e caryllion in piazza', 5, 0.00);
SET @t21 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 5, 1, 'visita', 'attrazione', 'Visita museo BMW', 'Monaco di Baviera', 'Visita al museo della BMW', 4, 10.00);
SET @t22 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 5, 3, 'visita', 'attrazione', 'Visita Zoo di Monaco', 'Monaco di Baviera', 'Visita allo Zoo di Monaco nonostante la pioggia', 5, 7.00);
SET @t23 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v6, 5, 2, 'visita', 'città', 'Visita all''Olympia park', 'Monaco di Baviera', 'Visita al villaggio olimpico delle olimpiadi del ''72 con bagno al laghetto', 3, 0.00);
SET @t24 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 1, 1, 'alloggio', 'albergo', 'Ocean Stay', 'Rabat', 'Albergo carino a cinquanta metri dalla spiaggia.', 4, 80.00);
SET @t25 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 2, 1, 'visita', 'attrazione', 'Museo della fotografia', 'Rabat', 'Museo in riva al mare sulla fotografia, ben curato e molto interessante', 4, 3.00);
SET @t26 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 2, 2, 'visita', 'mare', 'Plage de Rabat', 'Rabat', 'Spiaggia di sabbia', 5, 0.00);
SET @t27 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 2, 3, 'ristorazione', 'fast food', 'Le 40', 'Rabat', 'Paninoteca tipica', 3, 4.00);
SET @t28 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 3, 1, 'ristorazione', 'ristorante', 'Gloria Artisan Glacier', 'Rabat', 'Gelateria artigianale', 4, 5.00);
SET @t29 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 3, 2, 'ristorazione', 'fast food', 'Le Chicken', 'Rabat', 'Fast food con menù a base di pollo', 4, 6.00);
SET @t30 = LAST_INSERT_ID();
INSERT INTO `tappa` (`id_viaggio`, `numero_giorno`, `odg`, `ambito`, `tipologia`, `nome`, `località`, `descrizione`, `voto`, `costo`) VALUES
  (@v7, 4, 1, 'ristorazione', 'ristorante', 'Yamal Acham', 'Rabat', 'Ristorante tipico arabo', 5, 14.00);
SET @t31 = LAST_INSERT_ID();

-- 7) VISITA
INSERT INTO `visita` (`id_tappa`, `durata_ore`, `consiglio_pratico`) VALUES
  (@t2, 2, 'Prenota i biglietti online per evitare la coda; meglio al mattino presto.'),
  (@t5, 6, 'Porta abbigliamento a strati e una torcia frontale.'),
  (@t6, 4, NULL),
  (@t12, 4, 'Andare forniti di pedule. Ponte tibetano non indicato per cani o bambini piccoli'),
  (@t14, 3, 'Prenotare visita audioguidata in italiano. Priva di molte descrizioni tradotte'),
  (@t15, 5, 'Lasciate la macchina in paese e fatevi la passeggiata fino al castello. Sentiero immerso tra i boschi molto suggestivo. Pagate la visita guidata, soldi ben spesi!'),
  (@t17, 2, NULL),
  (@t18, 3, NULL),
  (@t21, 4, NULL),
  (@t22, 4, 'Prenotate anche il tour interno con giochi per i ragazzi'),
  (@t23, 6, 'Portarsi pranzo al sacco da casa, i prezzi dei banchetti dentro allo zoo sono altissimi'),
  (@t24, 2, NULL),
  (@t26, 4, NULL),
  (@t27, 8, 'Portarsi ombrellone o tendina, il vento alza tanta sabbia');

COMMIT;
