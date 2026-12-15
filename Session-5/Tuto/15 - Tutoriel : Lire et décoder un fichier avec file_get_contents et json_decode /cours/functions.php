<?php

/**
 * Renvoie la liste des derniers articles publiés
 * @return array Collection d'articles
 */
function get_dernier_articles()
{
  // sellect file path
  $file = __DIR__ . '/data/articles.json';

  // check if file exists
  if (!file_exists($file)) {
    return [];
  }
  ;
  // read file content
  $articles_content = file_get_contents($file);

  // decode json content
  $articles = json_decode($articles_content, true);

  // check if json decoding was successfull
  return is_array($articles) ? $articles : [];
}

/**
 * Renvoie la liste des catégories disponibles pour le filtrage
 * @return array Collection des catégories
 */
function get_categories()
{

  // set file path
  $file = __DIR__ . '/data/categories.json';

  // check if file exists
  if (!file_exists($file)) {
    return [];
  }

  // read file content
  $categories_content = file_get_contents($file);
  $catigories = json_decode($categories_content, true);

  // check if json was decoded successfully
  return is_array($catigories) ? $catigories : [];
}


?>