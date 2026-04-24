<?php
// Récupération des variables d'environnement (Railway/Vercel)
$host     = $_ENV['DB_HOST']     ?? getenv('DB_HOST')     ?? 'localhost';
$dbname   = $_ENV['DB_NAME']     ?? getenv('DB_NAME')     ?? 'agre_custom';
$user     = $_ENV['DB_USER']     ?? getenv('DB_USER')     ?? 'root';
$password = $_ENV['DB_PASS']     ?? getenv('DB_PASS')     ?? '';
$port     = $_ENV['DB_PORT']     ?? getenv('DB_PORT')     ?? '3306';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('DB Connection Error: ' . $e->getMessage());
    die("Erreur de connexion à la base de données. Veuillez réessayer plus tard.");
}
