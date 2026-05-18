<?php
require_once 'assets/models/CompteModel.php';
require_once 'assets/models/AdminModel.php';

class BanqueController {
    private $model;
    private $adminModel;
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->model = new CompteModel($pdo);
        $this->adminModel = new AdminModel($pdo);
    }
    
    public function handleUserRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['action']) && $data['action'] === 'effectuer_virement') {
                $result = $this->model->effectuerVirement(
                    $data['source_id'],
                    $data['destination_id'],
                    $data['montant'],
                    $data['mot_de_passe']
                );
                echo json_encode($result);
                exit;
            }
        }
        
        $comptes = $this->model->getAllComptes();
        include 'assets/views/header.php';
        include 'assets/views/dashboard.php';
        include 'assets/views/footer.php';
    }
    
    public function handleAdminRequest() {
        // Vérifier si l'admin est connecté
        if (!$this->adminModel->estConnecte()) {
            // Traitement du formulaire de connexion
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login_admin') {
                $username = isset($_POST['username']) ? $_POST['username'] : '';
                $password = isset($_POST['password']) ? $_POST['password'] : '';
                
                if ($this->adminModel->verifierConnexion($username, $password)) {
                    $stmt = $this->pdo->prepare("SELECT id, username FROM administrateurs WHERE username = ?");
                    $stmt->execute([$username]);
                    $admin = $stmt->fetch();
                    $this->adminModel->connecter($admin['id'], $admin['username']);
                    
                    // Redirection après connexion
                    header('Location: admin.php');
                    exit;
                } else {
                    $error = "Identifiants incorrects";
                }
            }
            
            // Afficher la page de connexion
            include 'assets/views/header.php';
            include 'assets/views/admin_login.php';
            include 'assets/views/footer.php';
            return;
        }
        
        // Gérer la déconnexion
        if (isset($_GET['logout'])) {
            $this->adminModel->deconnecter();
            header('Location: admin.php');
            exit;
        }
        
        // Traitement des requêtes AJAX pour création de compte
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['action']) && $data['action'] === 'creer_compte') {
                $result = $this->model->creerCompte(
                    $data['titulaire'],
                    $data['solde_initial'],
                    $data['mot_de_passe']
                );
                echo json_encode(['succes' => $result, 'message' => $result ? 'Compte créé avec succès' : 'Erreur lors de la création']);
                exit;
            }
        }
        
        // Afficher le dashboard admin
        $comptes = $this->model->getAllComptes();
        include 'assets/views/header.php';
        include 'assets/views/admin.php';
        include 'assets/views/footer.php';
    }
}
?>