<div class="dashboard">
    <div class="section" style="max-width: 500px; margin: 0 auto;">
        <h2><i class="fas fa-user"></i> Accès à mon compte</h2>
        
        <?php if(isset($error)): ?>
            <div class="message erreur" style="display: block; margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="formulaire">
            <input type="hidden" name="action" value="login_compte">
            
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> Numero du compte</label>
                <input type="number" name="compte_id" placeholder="Votre numero de compte" required autofocus>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mot de passe du compte</label>
                <input type="password" name="mot_de_passe" placeholder="Votre mot de passe" required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Voir mon solde
            </button>
        </form>
        
    </div>
</div>