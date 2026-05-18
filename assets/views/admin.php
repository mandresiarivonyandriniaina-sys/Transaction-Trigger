<div class="dashboard">
    <div class="section">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
            <h2><i class="fas fa-chart-line"></i> Administration</h2>
            <div style="display: flex; gap: 10px;">
                <a href="?logout=1" class="nav-link" style="background: #dc2626; color: white;">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
        <div class="comptes-grid">
            <?php foreach($comptes as $compte): ?>
            <div class="carte-compte">
                <div class="icone-compte">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3><?php echo htmlspecialchars($compte['titulaire']); ?></h3>
                <p class="solde"><?php echo number_format($compte['solde'], 2, ',', ' '); ?> Ar</p>
                <p class="id-compte">ID: <?php echo $compte['id']; ?></p>
                <small>Créé le: <?php echo date('d/m/Y', strtotime($compte['date_creation'])); ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="section">
        <h2><i class="fas fa-user-shield"></i> Créer un nouveau compte</h2>
        <form id="formCreationCompte" class="formulaire">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Titulaire du compte</label>
                <input type="text" id="titulaire" placeholder="Nom complet du titulaire" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-euro-sign"></i> Solde initial (Ar)</label>
                <input type="number" step="0.01" id="solde_initial" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mot de passe du compte</label>
                <input type="password" id="mot_de_passe_admin" placeholder="Mot de passe sécurisé" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Créer le compte bancaire
            </button>
        </form>
    </div>
    
    <div class="info-box">
        <i class="fas fa-info-circle"></i>
        <p>Les mots de passe sont stockés de manière sécurisée. Chaque compte aura besoin de son mot de passe pour effectuer des virements ou consulter son solde.</p>
    </div>
    
    <div id="message" class="message"></div>
</div>