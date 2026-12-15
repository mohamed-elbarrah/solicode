<?php

require_once('functions.php');

$books = getBooks();
$booksByDate = booksWithDateFilter($books, 2010);
$disponibleBooks = availableBooks($books);

$catRoman = booksWithCategoryFilter("Roman");
$catFiction = booksWithCategoryFilter("Fiction");
$catThriller = booksWithCategoryFilter("Thriller");


require('home-page.php');
?>