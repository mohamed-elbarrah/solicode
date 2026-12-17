-- select DB
use blog_n1;

-- create new catigory
INSERT INTO categories (libelle, couleur) VALUES ('Développement', 'bleu');

-- create new user
INSERT INTO utilisateursutilisateursutilisateurs (nom, prenom, email, mot_de_passe) VALUES ('Admin', 'Super', 'admin@blog.local', '$2y$10$e3MG7k/3i2t6YK2qj0Q4rOQcwwcBQVzOkWnE9CA/4O..p4P8656/W');

-- create new catigories
INSERT INTO categories (libelle, couleur) VALUES 
    ('UI / UX', 'rose'),
    ('Management', 'vert');

-- create author
INSERT INTO auteurs (nom, prenom,image_profil) VALUES ('Ali', 'Madani','author.jpg');

-- create article
INSERT INTO articles (titre, contenu, image, date_creation, categorie_id, auteur_id) VALUES
('Le métier de développeur et ses principales missions', 'Le développeur crée des applications...', 'article-example.png', '2026-02-14 10:00:00', 1, 1),
('Design UI/UX : Les bases pour commencer', 'L’expérience utilisateur est primordiale...', 'article-example.png', '2026-02-15 14:30:00', 2, 1);

-- verification results:
SELECT id, titre, date_creation, categorie_id, auteur_id FROM articles;

SELECT * FROM utilisateurs;
SELECT * FROM auteurs;
SELECT * FROM categories;
SELECT * FROM articles;



