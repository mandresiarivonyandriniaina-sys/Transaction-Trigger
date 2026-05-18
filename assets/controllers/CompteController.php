<?php
require_once 'assets/models/CompteModel.php';

class CompteController {
    private $model;
    
    public function __construct($pdo) {
        $this->model = new CompteModel($pdo);
    }
    
    public function handleRequest() {
        if (!isset($_SESSION['compte_id'])) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login_compte') {
                $compte_id = $_POST['compte_id'];
                $mot_de_passe = $_POST['mot_de_passe'];
                
                if ($this->model->verifierMotDePasse($compte_id, $mot_de_passe)) {
                    $_SESSION['compte_id'] = $compte_id;
                    $_SESSION['compte_titulaire'] = $this->model->getTitulaire($compte_id);
                    header('Location: compte.php');
                    exit;
                } else {
                    $error = "ID du compte ou mot de passe incorrect";
                }
            }
            
            include 'assets/views/header.php';
            include 'assets/views/compte_login.php';
            include 'assets/views/footer.php';
            exit;
        }
        
        if (isset($_GET['logout'])) {
            session_destroy();
            header('Location: compte.php');
            exit;
        }
        
        $compte_id = $_SESSION['compte_id'];
        $compte = $this->model->getCompteById($compte_id);
        $historique = $this->model->getHistoriqueByCompte($compte_id);
        
        include 'assets/views/header.php';
        include 'assets/views/compte_dashboard.php';
        include 'assets/views/footer.php';
    }
}
?>