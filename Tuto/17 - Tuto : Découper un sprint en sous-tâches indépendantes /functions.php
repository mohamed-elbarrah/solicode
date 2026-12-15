<?php
function get_derniers_articles() {
   
    $fichier = __DIR__ . '/articles.json';

   
    if (!file_exists($fichier)) {
        return [];
    }

   
    $contenu_json = file_get_contents($fichier);

   
    $articles = json_decode($contenu_json, true);

  
    return is_array($articles) ? $articles : [];
}