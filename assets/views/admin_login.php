<div class="dashboard">
    <div class="section" style="max-width: 500px; margin: 0 auto;">
        <h2><i class="fas fa-user-shield"></i> Accès Administration</h2>
        
        <?php if(isset($error)): ?>
            <div class="message erreur" style="display: block; margin-bottom: 20px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="formulaire">
            <input type="hidden" name="action" value="login_admin">
            
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
                <input type="text" name="username" placeholder="admin" required autofocus>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>
        
        <div class="info-box" style="margin-top: 20px;">
            <i class="fas fa-info-circle"></i>
            <p>Compte admin par défaut :<br>
            <strong>Utilisateur :</strong> admin<br>
            <strong>Mot de passe :</strong> admin123</p>
        </div>
    </div>
</div>