<?php
$host = 'localhost';
$dbname = 'bibliotheque_islamique'; // Remplace par le nom de ta base de données
$username = 'root';        // Remplace par ton nom d'utilisateur MySQL
$password = '70446100';            // Remplace par ton mot de passe MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Définir les options d'erreur
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
