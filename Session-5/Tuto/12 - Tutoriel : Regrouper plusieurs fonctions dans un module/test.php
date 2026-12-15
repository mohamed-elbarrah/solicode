<?php

require_once 'functions.php';

$articles = get_dernier_articles();
$categories = get_categories();


echo "nombre d'articles : " . count($articles) . "\n";
echo "nombre d'categories : " . count($categories) . "\n";