<?php
$host = '127.0.0.1';
$dbname = 'blog_n1';
$username = 'root';
$password = 'root';

try {

  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

  // config PDO to return exeption error..
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // config PDO to return results as associated array..
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

  // message for success connection..
  // echo ('DB connected successfull..');


} catch (PDOException $e) {
  die('DB not connected: ' . $e->getMessage());
}