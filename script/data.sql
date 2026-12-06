-- Activation des clés étrangères
PRAGMA foreign_keys = ON;

-- =========================================
-- 1. ROLES
-- =========================================

INSERT INTO role (libelle) VALUES
('admin'),
('utilisateur');

-- =========================================
-- 2. UTILISATEURS
-- =========================================

-- mdp: okokOKOK1!
INSERT INTO utilisateur (
    nom, email, mot_de_passe, actif, date_arrivee, role_id
) VALUES
(
    'Kevin',
    'admin@biblio.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    1,
    '2025-01-10',
    1
),
(
    'Manoa',
    'user@biblio.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    1,
    '2025-02-15',
    2
);

-- =========================================
-- 3. LIVRES
-- =========================================

INSERT INTO livre (
    titre, description, auteur, date_publication
) VALUES
(
    'Les Misérables',
    'Roman historique racontant la vie de Jean Valjean.',
    'Victor Hugo',
    '1862-01-01'
),
(
    'Le Petit Prince',
    'Conte philosophique et poétique.',
    'Antoine de Saint-Exupéry',
    '1943-04-06'
),
(
    'L Étranger',
    'Roman abordant l absurdité de la condition humaine.',
    'Albert Camus',
    '1942-01-01'
),
(
    '1984',
    'Roman dystopique sur une société totalitaire.',
    'George Orwell',
    '1949-06-08'
),
(
    'Père riche, père pauvre',
    'Livre sur les finances personnelles.',
    'Robert Kiyosaki',
    '1997-01-01'
),
(
    'Une brève histoire du temps',
    'Introduction aux grandes questions de cosmologie.',
    'Stephen Hawking',
    '1988-01-01'
),
(
    'L Algorithme et la programmation',
    'Introduction aux concepts fondamentaux de programmation.',
    'Thomas Cormen',
    '2009-01-01'
),
(
    'Clean Code',
    'Guide pratique pour écrire du code propre et maintenable.',
    'Robert C. Martin',
    '2008-08-01'
),
(
    'Introduction à la cybersécurité',
    'Présentation des concepts de sécurité informatique.',
    'William Stallings',
    '2018-01-01'
),
(
    'Le Comte de Monte-Cristo',
    'Roman d aventure et de vengeance.',
    'Alexandre Dumas',
    '1844-01-01'
);

-- =========================================
-- 4. EMPRUNTS
-- =========================================

-- Emprunt en cours
INSERT INTO emprunt (
    livre_id, utilisateur_id,
    date_emprunt, date_retour_prevue, date_retour
) VALUES
(
    1, 2,
    '2026-12-01 09:00:00',
    '2026-12-15 09:00:00',
    NULL
);

-- Emprunt déjà retourné
INSERT INTO emprunt (
    livre_id, utilisateur_id,
    date_emprunt, date_retour_prevue, date_retour
) VALUES
(
    2, 2,
    '2026-11-01 10:00:00',
    '2026-11-15 10:00:00',
    '2026-11-12 14:30:00'
);

-- Emprunt en retard
INSERT INTO emprunt (
    livre_id, utilisateur_id,
    date_emprunt, date_retour_prevue, date_retour
) VALUES
(
    3, 2,
    '2026-11-15 08:00:00',
    '2026-11-25 08:00:00',
    NULL
);

-- Deuxième emprunt en cours
INSERT INTO emprunt (
    livre_id, utilisateur_id,
    date_emprunt, date_retour_prevue, date_retour
) VALUES
(
    4, 2,
    '2026-12-03 11:00:00',
    '2026-12-17 11:00:00',
    NULL
);

