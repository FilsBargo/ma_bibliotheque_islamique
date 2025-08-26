<?php
session_start();
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Vérifier si la requête est POST et contient l'ID du livre
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_livre'])) {
    die("Requête invalide.");
}

$id_livre = (int)$_POST['id_livre'];
$id_utilisateur = $_SESSION['user_id'];

try {
    // Commencer une transaction
    $pdo->beginTransaction();

    // Vérifier la disponibilité du livre
    $stmt = $pdo->prepare("SELECT exemplaires_disponibles, prix_location FROM livres WHERE id_livre = ?");
    $stmt->execute([$id_livre]);
    $livre = $stmt->fetch();

    if (!$livre || $livre['exemplaires_disponibles'] <= 0) {
        throw new Exception("Ce livre n'est plus disponible.");
    }

    // Vérifier si l'utilisateur n'a pas déjà emprunté ce livre (et ne l'a pas encore rendu)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM emprunts WHERE id_livre = ? AND id_utilisateur = ? AND statut_emprunt IN ('En cours', 'En retard')");
    $stmt->execute([$id_livre, $id_utilisateur]);
    if ($stmt->fetchColumn() > 0) {
        throw new Exception("Vous avez déjà emprunté ce livre.");
    }

    // Calculer les dates
    $date_emprunt = date('Y-m-d');
    $date_retour_prevue = date('Y-m-d', strtotime('+14 days')); // 14 jours de location

    // Insérer l'emprunt
    $stmt = $pdo->prepare("
        INSERT INTO emprunts (
            id_livre, 
            id_utilisateur, 
            date_emprunt, 
            date_retour_prevue, 
            statut_emprunt,
            amende,
            remarques
        ) VALUES (?, ?, ?, ?, 'En cours', 0.00, '')
    ");
    $stmt->execute([$id_livre, $id_utilisateur, $date_emprunt, $date_retour_prevue]);

    // Décrémenter le nombre d'exemplaires disponibles
    $stmt = $pdo->prepare("UPDATE livres SET exemplaires_disponibles = exemplaires_disponibles - 1 WHERE id_livre = ?");
    $stmt->execute([$id_livre]);

    // Valider la transaction
    $pdo->commit();

    // Rediriger vers la page des locations avec un message de succès
    $_SESSION['success_message'] = "Location confirmée avec succès ! Vous devez retourner le livre avant le " . date('d/m/Y', strtotime($date_retour_prevue)) . ".";
    header('Location: locations.php');
    exit();
} catch (Exception $e) {
    // Annuler la transaction en cas d'erreur
    $pdo->rollback();

    // Rediriger avec un message d'erreur
    $_SESSION['error_message'] = $e->getMessage();
    header('Location: confirmation_location.php?id_livre=' . $id_livre);
    exit();
}