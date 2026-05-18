-- Création de la base de données
CREATE DATABASE IF NOT EXISTS `compte_bancaire`;
USE `compte_bancaire`;

-- Table des comptes bancaires
CREATE TABLE `comptes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `titulaire` VARCHAR(100) NOT NULL,
    `solde` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `mot_de_passe` VARCHAR(255) NOT NULL,
    `date_creation` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des administrateurs
CREATE TABLE `administrateurs` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `mot_de_passe` VARCHAR(255) NOT NULL,
    `date_creation` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table d'historique des transactions
CREATE TABLE `historique_transactions` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `compte_source` INT NOT NULL,
    `compte_destination` INT NOT NULL,
    `montant` DECIMAL(15,2) NOT NULL,
    `date_transfert` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`compte_source`) REFERENCES `comptes`(`id`),
    FOREIGN KEY (`compte_destination`) REFERENCES `comptes`(`id`)
) ENGINE=InnoDB;

-- Table des logs de sécurité
CREATE TABLE `logs_securite` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `description` TEXT NOT NULL,
    `date_evenement` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Vue pour l'historique complet avec noms des titulaires
CREATE VIEW vue_historique_complet AS
SELECT 
    h.id,
    h.compte_source,
    c1.titulaire as source_titulaire,
    h.compte_destination,
    c2.titulaire as destination_titulaire,
    h.montant,
    h.date_transfert
FROM historique_transactions h
JOIN comptes c1 ON h.compte_source = c1.id
JOIN comptes c2 ON h.compte_destination = c2.id
ORDER BY h.date_transfert DESC;

-- Trigger pour empêcher solde négatif
DELIMITER $$
CREATE TRIGGER `verifier_solde_positif`
BEFORE UPDATE ON `comptes`
FOR EACH ROW
BEGIN
    IF NEW.solde < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erreur : Le solde ne peut pas être négatif';
    END IF;
END$$
DELIMITER ;


