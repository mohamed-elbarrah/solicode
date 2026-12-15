<?php
require_once 'functions.php';


$articles = get_articles();

$categories = get_categories();


require('index-template.php');