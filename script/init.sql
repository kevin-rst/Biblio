-- sqlite3 biblio.db

PRAGMA foreign_keys = ON;

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    date_arrivee DATE NOT NULL DEFAULT (DATE('now')),
    role_id INTEGER NOT NULL DEFAULT 2,
    FOREIGN KEY (role_id) REFERENCES role(id)
);

CREATE TABLE livre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    description TEXT,
    auteur TEXT,
    date_publication DATE,
    est_supprime INTEGER NOT NULL DEFAULT 0 CHECK (est_supprime IN (0, 1))
);

CREATE TABLE historique_suppression (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    livre_id INTEGER NOT NULL,
    date_suppression DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INTEGER NOT NULL,
    FOREIGN KEY (livre_id) REFERENCES livre(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
);

CREATE TABLE emprunt (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    livre_id INTEGER NOT NULL,
    utilisateur_id INTEGER NOT NULL,
    date_emprunt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_retour_prevue DATETIME NOT NULL,
    date_retour DATETIME,
    FOREIGN KEY (livre_id) REFERENCES livre(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
);

CREATE TABLE notification (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    expediteur_id INTEGER NOT NULL,
    recepteur_id INTEGER NOT NULL,
    message TEXT NOT NULL,
    date_notification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expediteur_id) REFERENCES utilisateur(id),
    FOREIGN KEY (recepteur_id) REFERENCES utilisateur(id)
);

CREATE VIEW v_emprunts AS
SELECT 
    e.id,
    e.livre_id,
    e.utilisateur_id,
    e.date_emprunt,
    e.date_retour_prevue,
    e.date_retour,
    l.id AS livre_id,
    l.titre AS livre_titre,
    l.description AS livre_description,
    l.auteur AS livre_auteur,
    l.date_publication AS livre_date_publication,
    u.nom AS utilisateur_nom
FROM emprunt e
JOIN livre l ON e.livre_id = l.id
JOIN utilisateur u ON e.utilisateur_id = u.id;

CREATE VIEW v_notifications AS
SELECT 
    n.id,
    n.expediteur_id,
    n.recepteur_id,
    n.message,
    n.date_notification,
    u_expediteur.nom AS expediteur_nom,
    u_expediteur.email AS expediteur_email,
    u_recepteur.nom AS recepteur_nom,
    u_recepteur.email AS recepteur_email
FROM notification n
JOIN utilisateur u_expediteur ON n.expediteur_id = u_expediteur.id
JOIN utilisateur u_recepteur ON n.recepteur_id = u_recepteur.id;