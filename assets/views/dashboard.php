<div class="dashboard">
    <div class="section">
        <h2><i class="fas fa-chart-line"></i> Sécurité absolue. Performance immédiate.</h2>
        <div class="comptes-grid">
            <?php foreach($comptes as $compte): ?>
            <div class="carte-compte">
                <div class="icone-compte">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3><?php echo htmlspecialchars($compte['titulaire']); ?></h3>
                <p class="solde"><?php echo number_format($compte['solde'], 2, ',', ' '); ?> €</p>
                <p class="id-compte">ID: <?php echo $compte['id']; ?></p>
                <small>Créé le: <?php echo date('d/m/Y', strtotime($compte['date_creation'])); ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="section">
        <h2><i class="fas fa-exchange-alt"></i> Effectuer un virement</h2>
        <form id="formVirement" class="formulaire">
            <div class="form-group">
                <label><i class="fas fa-arrow-right-from-bracket"></i> Compte source (ID)</label>
                <input type="number" id="source_id" placeholder="Entrez votre de compte" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-arrow-right-to-bracket"></i> Compte destination (ID)</label>
                <input type="number" id="destination_id" placeholder="Numero du compte destinataire" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-coins"></i> Montant (Ar)</label>
                <input type="number" step="0.01" id="montant" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-key"></i> Votre mot de passe</label>
                <input type="password" id="mot_de_passe_virement" placeholder="Mot de passe" required>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Exécuter le virement
            </button>
        </form>
    </div>
    
    <div id="message" class="message"></div>
</div>