-- select DB
USE blog_n1;

-- set a as aliase of articles table, c for categories table
SELECT 
    a.*, 
    c.libelle AS categorie_libelle, 
    c.couleur AS categorie_couleur
FROM articles a
JOIN categories c ON a.categorie_id = c.id
ORDER BY a.date_creation DESC
LIMIT 6;