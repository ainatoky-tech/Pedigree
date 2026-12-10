-- ============================================================================
-- 1. TABLES DE BASE (INDÉPENDANTES)
-- ============================================================================

-- Table centrale pour normaliser et éviter la redondance des coordonnées physiques
CREATE TABLE identites (
    id_identite INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    tel VARCHAR(20) NOT NULL
);

-- Table des statuts possibles pour un rendez-vous
CREATE TABLE statut_rendez_vous (
    id_statut INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL -- 'Planifié', 'Repoussé', 'Annulé', 'Terminé'
);

-- Table des rôles du personnel
CREATE TABLE roles (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL -- 'Administrateur', 'Gestionnaire', 'Utilisateur'
);

-- Table des espèces animales
CREATE TABLE espece (
    id_species INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(50) NOT NULL -- 'Chien', 'Chat', 'Oiseau', etc.
);

-- ============================================================================
-- 2. TABLES EN LIEN AVEC LES IDENTITÉS (PERSONNEL & CLIENTS)
-- ============================================================================

-- Table des comptes utilisateurs (Personnel connecté)
CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    id_identite INT NOT NULL,
    mdp_hash VARCHAR(255) NOT NULL, -- Mot de passe sécurisé (Besoin Authentification)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Date d'entrée en service
    deleted_at TIMESTAMP NULL DEFAULT NULL, -- NULL = Actif, Date = Dans la corbeille de l'admin
    FOREIGN KEY (id_identite) REFERENCES identites(id_identite) ON DELETE CASCADE
);

-- Table de liaison pour associer un ou plusieurs rôles à un utilisateur
CREATE TABLE utilisateur_role (
    id_utilisateur INT,
    id_role INT,
    PRIMARY KEY (id_utilisateur, id_role),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_role) REFERENCES roles(id_role) ON DELETE CASCADE
);

-- Table des médecins vétérinaires de la structure
CREATE TABLE medecins (
    id_medecin INT AUTO_INCREMENT PRIMARY KEY,
    id_identite INT NOT NULL,
    FOREIGN KEY (id_identite) REFERENCES identites(id_identite) ON DELETE CASCADE
);

-- Table des clients (Propriétaires des animaux)
CREATE TABLE clients (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    id_identite INT NOT NULL,
    FOREIGN KEY (id_identite) REFERENCES identites(id_identite) ON DELETE CASCADE
);

-- ============================================================================
-- 3. ANIMAUX & CONSULTATIONS
-- ============================================================================

-- Table des animaux liés à un client
CREATE TABLE animal (
    id_animal INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    nom_animal VARCHAR(50) NOT NULL,
    id_species INT NOT NULL,
    FOREIGN KEY (id_client) REFERENCES clients(id_client) ON DELETE CASCADE,
    FOREIGN KEY (id_species) REFERENCES espece(id_species) ON DELETE RESTRICT
);

-- Table principale des rendez-vous
CREATE TABLE rendez_vous (
    id_rendez_vous INT AUTO_INCREMENT PRIMARY KEY,
    id_animal INT NOT NULL, -- Pointé sur l'animal (ce qui permet de retrouver la fiche patient + le client)
    id_medecin INT NOT NULL,
    cabinet VARCHAR(50) NOT NULL,
    datetime_prevue DATETIME NOT NULL,
    id_statut INT NOT NULL,
    inCorbeille BOOLEAN DEFAULT FALSE, -- FALSE = Normal, TRUE = Corbeille du gestionnaire
    FOREIGN KEY (id_animal) REFERENCES animal(id_animal) ON DELETE CASCADE,
    FOREIGN KEY (id_medecin) REFERENCES medecins(id_medecin) ON DELETE RESTRICT,
    FOREIGN KEY (id_statut) REFERENCES statut_rendez_vous(id_statut)
);

-- Table de l'historique des rapports et reports de rendez-vous
CREATE TABLE report_rendez_vous (
    id_report INT AUTO_INCREMENT PRIMARY KEY,
    id_rendez_vous INT NOT NULL,
    date_consultation_origine DATETIME NOT NULL,
    date_report DATETIME NOT NULL,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rendez_vous) REFERENCES rendez_vous(id_rendez_vous) ON DELETE CASCADE
);

-- Table du journal d'audit pour tracer l'activité sur les consultations
CREATE TABLE journal_audit (
    id_journalisation INT AUTO_INCREMENT PRIMARY KEY,
    id_rendez_vous INT NOT NULL,
    action ENUM('creer', 'annullée', 'reporté', 'en corbeille', 'restaurer') NOT NULL,
    date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rendez_vous) REFERENCES rendez_vous(id_rendez_vous) ON DELETE CASCADE
);
