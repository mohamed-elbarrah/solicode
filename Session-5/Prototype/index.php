<?php
require 'functions.php';
$projects = get_projects();
$categoryCount = count_categories($projects);
$projectCountsByCategory = count_projects_by_category($projects);
require('projects-template.php');
?>