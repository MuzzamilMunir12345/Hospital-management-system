<?php
// config.php
$DB_HOST = 'localhost';
$DB_NAME = 'doctors';     // apna DB naam yahan
$DB_USER = 'root';       // apna DB user
$DB_PASS = '';           // apna DB password

try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}
