-- select DB
USE blog_n1;

-- get all articles
SELECT * FROM articles;

-- get spesific data for articles
SELECT id, titre, date_creation, image, categorie_id FROM articles;

-- get articles by date cration from newest to oldest with 6 articles max only..
SELECT id, titre, date_creation, image, categorie_id
FROM articles
ORDER BY date_creation DESC
LIMIT 6;