-- Script SQL complet pour l'application de gestion des inscriptions académiques
-- Base MySQL / MariaDB

SET sql_mode = 'STRICT_ALL_TABLES';
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS gestion_inscriptions
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_inscriptions;

CREATE TABLE IF NOT EXISTS roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NULL,
    date_naissance DATE NULL,
    sexe ENUM('Homme','Femme','Autre') DEFAULT 'Homme',
    adresse TEXT NULL,
    statut ENUM('Actif','Inactif') NOT NULL DEFAULT 'Actif',
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_utilisateurs_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS facultes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL UNIQUE,
    description TEXT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS departements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    faculte_id INT UNSIGNED NOT NULL,
    nom VARCHAR(150) NOT NULL,
    description TEXT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_departements_faculte FOREIGN KEY (faculte_id) REFERENCES facultes(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY uk_departement_faculte_nom (faculte_id, nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS promotions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    departement_id INT UNSIGNED NOT NULL,
    nom VARCHAR(120) NOT NULL,
    annee_debut YEAR NOT NULL,
    annee_fin YEAR NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_promotions_departement FOREIGN KEY (departement_id) REFERENCES departements(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY uk_promotion_departement_nom (departement_id, nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS annees_academiques (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS etudiants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT UNSIGNED NOT NULL,
    matricule VARCHAR(30) NOT NULL UNIQUE,
    cin VARCHAR(30) NOT NULL UNIQUE,
    nationalite VARCHAR(100) NULL,
    telephone VARCHAR(30) NULL,
    adresse TEXT NULL,
    niveau VARCHAR(60) NULL,
    statut_inscription ENUM('Non-déposé','En cours','Validé','Rejeté') NOT NULL DEFAULT 'Non-déposé',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_etudiants_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inscriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT UNSIGNED NOT NULL,
    faculte_id INT UNSIGNED NOT NULL,
    departement_id INT UNSIGNED NOT NULL,
    promotion_id INT UNSIGNED NOT NULL,
    annee_academique_id INT UNSIGNED NOT NULL,
    statut ENUM('En cours','Validé','Rejeté','Annulé') NOT NULL DEFAULT 'En cours',
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_validation DATETIME NULL,
    motif_rejet TEXT NULL,
    commentaire_admin TEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_inscriptions_etudiant FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptions_faculte FOREIGN KEY (faculte_id) REFERENCES facultes(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptions_departement FOREIGN KEY (departement_id) REFERENCES departements(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptions_promotion FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptions_annee FOREIGN KEY (annee_academique_id) REFERENCES annees_academiques(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_inscriptions_statut (statut),
    INDEX idx_inscriptions_etudiant (etudiant_id),
    INDEX idx_inscriptions_faculte (faculte_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inscription_id INT UNSIGNED NULL,
    etudiant_id INT UNSIGNED NOT NULL,
    type_document VARCHAR(100) NOT NULL,
    nom_fichier_original VARCHAR(255) NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    format_fichier ENUM('pdf','jpg','jpeg','png') NOT NULL,
    taille_octets INT UNSIGNED NOT NULL,
    statut ENUM('Téléversé','Validé','Rejeté') NOT NULL DEFAULT 'Téléversé',
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_documents_inscription FOREIGN KEY (inscription_id) REFERENCES inscriptions(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_documents_etudiant FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_documents_etudiant (etudiant_id),
    INDEX idx_documents_inscription (inscription_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT UNSIGNED NOT NULL,
    message VARCHAR(255) NOT NULL,
    type_notification ENUM('info','succès','alerte','erreur') NOT NULL DEFAULT 'info',
    lu TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_notifications_utilisateur (utilisateur_id),
    INDEX idx_notifications_lu (lu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS journaux_activites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT UNSIGNED NOT NULL,
    action VARCHAR(150) NOT NULL,
    details TEXT NULL,
    ip_adresse VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_journaux_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_journaux_utilisateur (utilisateur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de référence initiales
INSERT INTO roles (nom, description) VALUES
('Super administrateur', 'Accès total à l’application'),
('Administrateur', 'Gestion des entités et des inscriptions'),
('Étudiant', 'Accès réservé à l’espace étudiant');

INSERT INTO facultes (nom, description) VALUES
('Faculté des Sciences', 'Enseignement des sciences fondamentales et appliquées'),
('Faculté des Lettres et Sciences Humaines', 'Enseignement des lettres et des sciences humaines');

INSERT INTO departements (faculte_id, nom, description) VALUES
(1, 'Informatique', 'Département d’informatique et systèmes d’information'),
(1, 'Mathématiques', 'Département de mathématiques'),
(2, 'Langues', 'Département des langues étrangères'),
(2, 'Histoire', 'Département d’histoire');

INSERT INTO promotions (departement_id, nom, annee_debut, annee_fin) VALUES
(1, 'Licence 1 Informatique', 2026, 2027),
(1, 'Licence 2 Informatique', 2027, 2028),
(2, 'Licence 1 Mathématiques', 2026, 2027),
(3, 'Licence 1 Langues', 2026, 2027);

INSERT INTO annees_academiques (nom, date_debut, date_fin, active) VALUES
('2026-2027', '2026-09-01', '2027-06-30', 1),
('2025-2026', '2025-09-01', '2026-06-30', 0);
