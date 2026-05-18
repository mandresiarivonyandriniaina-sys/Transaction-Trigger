<?php
// Démarrer la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Activer l'affichage des erreurs temporairement (à supprimer après)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'assets/config/database.php';
require_once 'assets/controllers/BanqueController.php';

try {
    $controller = new BanqueController($pdo);
    $controller->handleAdminRequest();
} catch(Exception $e) {
    echo "Erreur : " . $e->getMessage();
    error_log($e->getMessage());
}
?>