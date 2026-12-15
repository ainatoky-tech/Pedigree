PRAGMA foreign_keys = ON;

CREATE TABLE identites (
    id_identite INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    tel TEXT NOT NULL
);

CREATE TABLE statut_rendez_vous (
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE roles (
    id_role INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE espece (
    id_species INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL UNIQUE
);

CREATE TABLE cabinets (
    id_cabinet INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    adresse TEXT,
    tel TEXT
);

CREATE TABLE utilisateurs (
    id_utilisateur INTEGER PRIMARY KEY AUTOINCREMENT,
    id_identite INTEGER NOT NULL,
    mdp_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL,
    FOREIGN KEY (id_identite) REFERENCES identites(id_identite) ON DELETE CASCADE
);

CREATE TABLE utilisateur_role (
    id_utilisateur INTEGER NOT NULL,
    id_role INTEGER NOT NULL,
    PRIMARY KEY (id_utilisateur, id_role),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_role) REFERENCES roles(id_role) ON DELETE CASCADE
);

CREATE TABLE medecins (
    id_medecin INTEGER PRIMARY KEY AUTOINCREMENT,
    id_identite INTEGER NOT NULL,
    id_cabinet INTEGER NOT NULL,
    FOREIGN KEY (id_cabinet) REFERENCES cabinets(id_cabinet),
    FOREIGN KEY (id_identite) REFERENCES identites(id_identite) ON DELETE CASCADE
);

CREATE TABLE clients (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    id_identite INTEGER NOT NULL,
    FOREIGN KEY (id_identite) REFERENCES identites(id_identite) ON DELETE CASCADE
);

CREATE TABLE animal (
    id_animal INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER NOT NULL,
    id_utilisateur INTEGER,
    nom_animal TEXT NOT NULL,
    id_species INTEGER NOT NULL,
    FOREIGN KEY (id_client) REFERENCES clients(id_client) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE SET NULL,
    FOREIGN KEY (id_species) REFERENCES espece(id_species) ON DELETE RESTRICT
);

CREATE TABLE rendez_vous (
    id_rendez_vous INTEGER PRIMARY KEY AUTOINCREMENT,
    id_animal INTEGER NOT NULL,
    id_medecin INTEGER NOT NULL,
    id_cabinet INTEGER NOT NULL,
    cabinet TEXT NOT NULL,
    datetime_prevue TEXT NOT NULL,
    id_statut INTEGER NOT NULL,
    inCorbeille INTEGER NOT NULL DEFAULT 0 CHECK (inCorbeille IN (0, 1)),
    FOREIGN KEY (id_animal) REFERENCES animal(id_animal) ON DELETE CASCADE,
    FOREIGN KEY (id_medecin) REFERENCES medecins(id_medecin) ON DELETE RESTRICT,
    FOREIGN KEY (id_cabinet) REFERENCES cabinets(id_cabinet),
    FOREIGN KEY (id_statut) REFERENCES statut_rendez_vous(id_statut)
);

CREATE TABLE report_rendez_vous (
    id_report INTEGER PRIMARY KEY AUTOINCREMENT,
    id_rendez_vous INTEGER NOT NULL,
    date_consultation_origine TEXT NOT NULL,
    date_report TEXT NOT NULL,
    date_modification TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rendez_vous) REFERENCES rendez_vous(id_rendez_vous) ON DELETE CASCADE
);

CREATE TABLE journal_audit (
    id_journalisation INTEGER PRIMARY KEY AUTOINCREMENT,
    id_rendez_vous INTEGER NOT NULL,
    action TEXT NOT NULL CHECK (
        action IN ('creer', 'annullée', 'terminé', 'reporté', 'en corbeille', 'restaurer')
    ),
    date_action TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rendez_vous) REFERENCES rendez_vous(id_rendez_vous) ON DELETE CASCADE
);

INSERT OR IGNORE INTO roles (libelle) VALUES
    ('Administrateur'),
    ('Gestionnaire'),
    ('Utilisateur'),
    ('Client');

INSERT OR IGNORE INTO statut_rendez_vous (libelle) VALUES
    ('Planifié'),
    ('Repoussé'),
    ('Annulé'),
    ('Terminé');
