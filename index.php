<?php
session_start();
require_once 'assets/config/database.php';
require_once 'assets/controllers/BanqueController.php';

$controller = new BanqueController($pdo);
$controller->handleUserRequest();
?>