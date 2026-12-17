<?php
//connect DB
include_once('./db.php');

// write and prepare the sql quiery
$sql = "
  SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
  FROM articles a
  JOIN categories c ON a.categorie_id = c.id
  ORDER BY a.date_creation DESC
  LIMIT 6
";

// execute the quiry in DB and fetch the results as articles
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll();

// execute quiery to get categories ordered by ASC
$stmtCategories = $pdo->query('SELECT * FROM categories ORDER BY libelle ASC');
$categories = $stmtCategories->fetchAll();


var_dump($articles);
var_dump($categories);

