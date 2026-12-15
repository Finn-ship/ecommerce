PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL DEFAULT ''
);

INSERT OR IGNORE INTO categorie (id, nom, description) VALUES
    (1, 'Hommes', 'Vêtements et accessoires pour hommes.'),
    (2, 'Femmes', 'Vêtements et accessoires pour femmes.'),
    (3, 'Enfants', 'Une sélection pour les enfants.');
