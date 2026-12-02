-- R-FIL : création de la table des contacts.
-- Exécuté par l'image MariaDB au premier démarrage uniquement (volume vide),
-- dans la base désignée par MARIADB_DATABASE.

SET NAMES utf8mb4;

CREATE TABLE contacts (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom     VARCHAR(80)  NOT NULL,
    prenom  VARCHAR(80)  NOT NULL,
    email   VARCHAR(190) NOT NULL,
    ville   VARCHAR(80)  NOT NULL,
    cree_le DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_contacts_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
