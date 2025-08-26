<?php
//connection a la base de données
$host = 'localhost';
$db = 'bibliotheque_islamique';
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
