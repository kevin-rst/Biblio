-- sqlite3 biblio.db
CREATE DATABASE IF NOT EXISTS biblio_review;
USE biblio_review;

CREATE TABLE role (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    date_arrivee DATE NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES role(id)
);

CREATE TABLE livre (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    auteur VARCHAR(255),
    date_publication DATE,
    est_supprime BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE historique_suppression (
    id INT PRIMARY KEY AUTO_INCREMENT,
    livre_id INT NOT NULL,
    date_suppression DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    FOREIGN KEY (livre_id) REFERENCES livre(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
);

CREATE TABLE emprunt (
    id INT PRIMARY KEY AUTO_INCREMENT,
    livre_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_emprunt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_retour_prevue DATETIME NOT NULL,
    date_retour DATETIME,
    FOREIGN KEY (livre_id) REFERENCES livre(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
);

CREATE TABLE notification (
    id INT PRIMARY KEY AUTO_INCREMENT,
    expediteur_id INT NOT NULL,
    recepteur_id INT NOT NULL,
    message TEXT NOT NULL,
    date_notification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expediteur_id) REFERENCES utilisateur(id),
    FOREIGN KEY (recepteur_id) REFERENCES utilisateur(id)
);