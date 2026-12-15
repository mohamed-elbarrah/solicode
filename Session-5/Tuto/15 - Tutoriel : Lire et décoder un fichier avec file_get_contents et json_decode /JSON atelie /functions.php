<?php
function getBooks()
{
  $file = __DIR__ . '/data/books.json';

  if (!file_exists($file)) {
    echo 'file books.json not exist';
    return [];
  }

  $content = file_get_contents($file);
  $books = json_decode($content, true);

  return is_array($books) ? $books : [];
}

function booksWithDateFilter($books, $annee = 2020)
{
  $results = [];
  foreach ($books as $book) {
    if ($book['annee_publicstion'] >= $annee) {
      $results[] = $book;
    }
  }
  return $results;
}

function availableBooks($books)
{
  $results = [];
  foreach ($books as $book) {
    if ($book['disponibilite']) {
      $results[] = $book;
    }
  }
  return $results;
}

function booksWithCategoryFilter($category)
{
  $books = getBooks();
  $categoryCounts = 0;

  foreach ($books as $book) {
    if ($book['categorie'] === $category) {
      $categoryCounts++;
    }
  }
  return $categoryCounts;

}




?>