<?php
// Récupération de la liste des livres depuis la base de données
$sql = "SELECT * FROM livres WHERE exemplaires_disponibles > 0 ORDER BY titre ASC";
require_once 'db_connexion.php';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
