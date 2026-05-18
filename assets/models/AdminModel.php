<?php
class AdminModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function verifierConnexion($username, $mot_de_passe) {
        try {
            $stmt = $this->pdo->prepare("SELECT id, username, mot_de_passe FROM administrateurs WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            error_log("Erreur vérification connexion: " . $e->getMessage());
            return false;
        }
    }
    
    public function estConnecte() {
        return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
    }
    
    public function connecter($id, $username) {
        $_SESSION['admin_id'] = $id;
        $_SESSION['admin_username'] = $username;
    }
    
    public function deconnecter() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            unset($_SESSION['admin_id']);
            unset($_SESSION['admin_username']);
        }
    }
}
?>