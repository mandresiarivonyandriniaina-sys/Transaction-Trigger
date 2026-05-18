<?php
class CompteModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getAllComptes() {
        $stmt = $this->pdo->query("SELECT id, titulaire, solde, date_creation FROM comptes ORDER BY id");
        return $stmt->fetchAll();
    }
    
    public function getCompteById($id) {
        $stmt = $this->pdo->prepare("SELECT id, titulaire, solde, date_creation FROM comptes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getTitulaire($id) {
        $stmt = $this->pdo->prepare("SELECT titulaire FROM comptes WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result['titulaire'] : null;
    }
    
    public function getHistoriqueByCompte($compte_id) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM vue_historique_complet 
            WHERE compte_source = ? OR compte_destination = ?
            ORDER BY date_transfert DESC
            LIMIT 50
        ");
        $stmt->execute([$compte_id, $compte_id]);
        return $stmt->fetchAll();
    }
    
    public function creerCompte($titulaire, $solde_initial, $mot_de_passe) {
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO comptes (titulaire, solde, mot_de_passe) VALUES (?, ?, ?)");
        return $stmt->execute([$titulaire, $solde_initial, $mot_de_passe_hash]);
    }
    
    public function verifierMotDePasse($compte_id, $mot_de_passe) {
        $stmt = $this->pdo->prepare("SELECT mot_de_passe FROM comptes WHERE id = ?");
        $stmt->execute([$compte_id]);
        $compte = $stmt->fetch();
        return $compte && password_verify($mot_de_passe, $compte['mot_de_passe']);
    }
    
    public function effectuerVirement($source_id, $destination_id, $montant, $mot_de_passe) {
        if (!$this->verifierMotDePasse($source_id, $mot_de_passe)) {
            return ['succes' => false, 'message' => 'Mot de passe incorrect'];
        }
        
        if ($source_id == $destination_id) {
            return ['succes' => false, 'message' => 'Vous ne pouvez pas faire un virement vers vous-même'];
        }
        
        try {
            $this->pdo->beginTransaction();
            
            $stmt = $this->pdo->prepare("SELECT solde FROM comptes WHERE id = ? FOR UPDATE");
            $stmt->execute([$source_id]);
            $source = $stmt->fetch();
            
            if (!$source) {
                throw new Exception('Compte source introuvable');
            }
            
            if ($source['solde'] < $montant) {
                throw new Exception('Solde insuffisant');
            }
            
            $stmt = $this->pdo->prepare("SELECT id FROM comptes WHERE id = ?");
            $stmt->execute([$destination_id]);
            if (!$stmt->fetch()) {
                throw new Exception('Compte destination introuvable');
            }
            
            $stmt = $this->pdo->prepare("UPDATE comptes SET solde = solde - ? WHERE id = ?");
            $stmt->execute([$montant, $source_id]);
            
            $stmt = $this->pdo->prepare("UPDATE comptes SET solde = solde + ? WHERE id = ?");
            $stmt->execute([$montant, $destination_id]);
            
            $stmt = $this->pdo->prepare("INSERT INTO historique_transactions (compte_source, compte_destination, montant) VALUES (?, ?, ?)");
            $stmt->execute([$source_id, $destination_id, $montant]);
            
            $this->pdo->commit();
            return ['succes' => true, 'message' => 'Virement effectué avec succès'];
            
        } catch(Exception $e) {
            $this->pdo->rollBack();
            
            $stmt = $this->pdo->prepare("INSERT INTO logs_securite (description) VALUES (?)");
            $stmt->execute(["Échec virement : " . $e->getMessage()]);
            
            return ['succes' => false, 'message' => $e->getMessage()];
        }
    }
}
?>