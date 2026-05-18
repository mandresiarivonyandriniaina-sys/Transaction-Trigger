<?php
session_start();
require_once 'assets/config/database.php';
require_once 'assets/controllers/CompteController.php';

$controller = new CompteController($pdo);
$controller->handleRequest();
?>