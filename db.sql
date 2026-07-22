-- ============================================================
-- BASE DE DONNÉES : SYSTÈME DE GESTION DES STAGIAIRES (V2)
-- ============================================================ 
--CREATE TABLE personne (id_per INT AUTO_INCREMENT PRIMARY KEY,numero_cni INT,nom VARCHAR(100),prenom VARCHAR(100));

-- 1. Table parente : Identité et Connexion
CREATE TABLE Users (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('RH', 'Stagiaire', 'Encadrant') NOT NULL
);

-- 2. Table ResponsableRH (Hérite de Users)
CREATE TABLE ResponsableRH (
    id_user INT PRIMARY KEY,
    FOREIGN KEY (id_user) REFERENCES Users(id) ON DELETE CASCADE
);

-- 3. Table Encadrant (Hérite de Users)
CREATE TABLE Encadrant (
    id_user INT PRIMARY KEY,
    FOREIGN KEY (id_user) REFERENCES Users(id) ON DELETE CASCADE
);

-- 4. Table Stagiaire (Hérite de Users)
CREATE TABLE Stagiaire (
    id_user INT PRIMARY KEY,
    filiere VARCHAR(100),
    date_debut DATE,
    date_fin DATE,
    status_general ENUM( 'Actif', 'Terminé', 'Interrompu') DEFAULT 'Actif',
    id_encadrant INT NOT NULL,-- Relation 1..1 avec Encadrant
    id_rh INT NOT NULL,        -- Relation 1..1 avec ResponsableRH
    FOREIGN KEY (id_user) REFERENCES Users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_encadrant) REFERENCES Encadrant(id_user),
    FOREIGN KEY (id_rh) REFERENCES ResponsableRH(id_user)
);

-- 5. Table Pointage (Suivi quotidien)
CREATE TABLE Pointage (
    id_pointage INT PRIMARY KEY AUTO_INCREMENT,
    date_pointage DATE DEFAULT (CURRENT_DATE),
    heure_arrivee TIME,
    heure_depart TIME,
    statut_journalier ENUM('Présent', 'Absent', 'En attente', 'En retard') DEFAULT 'En attente',
    id_stagiaire INT NOT NULL,
    FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire(id_user) ON DELETE CASCADE
);

-- 6. Table Absence (Lien avec Stagiaire et Encadrant pour validation)
CREATE TABLE Absence (
    id_absence INT PRIMARY KEY AUTO_INCREMENT,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif TEXT,
    statut_validation ENUM('En attente', 'Validée', 'Refusée') DEFAULT 'En attente',
    id_stagiaire INT NOT NULL,
    id_encadrant INT NOT NULL, -- L'encadrant qui valide l'absence
    FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_encadrant) REFERENCES Encadrant(id_user)
);

-- 7. Table Rapport (Géré par RH pour un stagiaire)
CREATE TABLE Rapport (
    id_rapport INT PRIMARY KEY AUTO_INCREMENT,
    periode DATE,
    taux_assiduite FLOAT,
    id_rh INT NOT NULL,
    id_stagiaire INT NOT NULL, -- Ajouté pour lier le rapport à un stagiaire précis
    FOREIGN KEY (id_rh) REFERENCES ResponsableRH(id_user),
    FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire(id_user)
);

-- 8. Table Notification (Liaison spécifique Stagiaire/Encadrant)
CREATE TABLE Notification (
    id_notification INT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(50),
    message TEXT,
    est_lue BOOLEAN DEFAULT FALSE,
    id_stagiaire INT DEFAULT NULL,
    id_encadrant INT DEFAULT NULL,
    FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_encadrant) REFERENCES Encadrant(id_user) ON DELETE CASCADE
);





-- -- Création de la table utilisateurs (corrigée)
-- CREATE TABLE utilisateurs (
--     id INT NOT NULL AUTO_INCREMENT,
--     nom VARCHAR(100),
--     sexe VARCHAR(10),
--     tel VARCHAR(12),
--     lieu VARCHAR(100),
--     date DATE,
--     susspendu VARCHAR(100),
--     password VARCHAR(100),
--     PRIMARY KEY (id)
-- );

-- -- Création de la table suggestion avec clé primaire et étrangère
-- CREATE TABLE suggestion (
--     id_sg INT NOT NULL AUTO_INCREMENT,
--     date_sg DATE,
--     objet VARCHAR(100),
--     message TEXT,
--     id INT NOT NULL,
--     PRIMARY KEY (id_sg),
--     FOREIGN KEY (id) REFERENCES utilisateurs(id) ON DELETE CASCADE
-- );
