<?php
function printarticle() {
   
   require_once "functions.php";


  
$articles=get_derniers_articles();


 print_r("id for first article is       : ".$articles[0]["id"]);
echo "<br>";
 print_r("title for  first article is   :".$articles[0]["titre"]);




}

printarticle();