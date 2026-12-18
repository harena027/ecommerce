PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL,
    image TEXT NOT NULL,
    position INTEGER NOT NULL DEFAULT 0
);

INSERT INTO categorie (nom, slug, description, image, position) VALUES
    ('Femmes', 'femmes', 'Des détails soignés, du jour au soir.', '/assets/images/women-01.jpg', 1),
    ('Hommes', 'hommes', 'Des basiques solides et quelques audaces.', '/assets/images/men-02.jpg', 2),
    ('Enfants', 'enfants', 'Confortable, résistant, prêt pour la récré.', '/assets/images/kid-01.jpg', 3),
    ('Accessoires', 'accessoires', 'Des accessoires choisis pour compléter chaque tenue.', '/assets/images/baner-right-image-04.jpg', 4);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL,
    prix REAL NOT NULL,
    image TEXT NOT NULL,
    nouveaute INTEGER NOT NULL DEFAULT 0,
    position INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE CASCADE
);

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'New Green Jacket', 'new-green-jacket', 'Une veste verte aux lignes simples, confortable et facile à porter.', 75.00, '/assets/images/women-01.jpg', 1, 1 FROM categorie WHERE slug = 'femmes';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Classic Dress', 'classic-dress', 'Une robe classique aux détails soignés pour toutes les occasions.', 45.00, '/assets/images/women-02.jpg', 1, 2 FROM categorie WHERE slug = 'femmes';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Spring Collection', 'spring-collection', 'Une pièce légère de la collection printanière.', 130.00, '/assets/images/women-03.jpg', 1, 3 FROM categorie WHERE slug = 'femmes';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Classic Spring', 'classic-spring', 'Un basique solide pensé pour tous les styles urbains.', 120.00, '/assets/images/men-01.jpg', 1, 1 FROM categorie WHERE slug = 'hommes';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Air Force 1 X', 'air-force-1-x', 'Une basket basse blanche, un contrepoint noir au talon et à la semelle. Simple à porter, facile à associer.', 90.00, '/assets/images/men-02.jpg', 1, 2 FROM categorie WHERE slug = 'hommes';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Love Nana 20', 'love-nana-20', 'Une création audacieuse mêlant confort et caractère.', 150.00, '/assets/images/men-03.jpg', 1, 3 FROM categorie WHERE slug = 'hommes';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'School Collection', 'school-collection', 'Une collection confortable, résistante et prête pour la récré.', 80.00, '/assets/images/kid-01.jpg', 1, 1 FROM categorie WHERE slug = 'enfants';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Summer Cap', 'summer-cap', 'Une casquette légère pour accompagner les journées d’été.', 12.00, '/assets/images/kid-02.jpg', 1, 2 FROM categorie WHERE slug = 'enfants';

INSERT INTO produit (categorie_id, nom, slug, description, prix, image, nouveaute, position)
SELECT id, 'Classic Kid', 'classic-kid', 'Une pièce facile à porter pour les enfants actifs.', 30.00, '/assets/images/kid-03.jpg', 1, 3 FROM categorie WHERE slug = 'enfants';
