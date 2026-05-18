<div class="dashboard">
    <div class="section" style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
            <div>
                <h2><i class="fas fa-user-circle"></i> Bienvenue, <?php echo htmlspecialchars($_SESSION['compte_titulaire']); ?></h2>
                <p class="id-compte" style="font-size: 14px;">ID du compte: <?php echo $_SESSION['compte_id']; ?></p>
            </div>
            <a href="?logout=1" class="nav-link" style="background: #dc2626; color: white;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
        
        <div class="solde-card" style="background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; padding: 30px; text-align: center; margin-bottom: 30px;">
            <i class="fas fa-euro-sign" style="font-size: 48px; color: white; opacity: 0.9;"></i>
            <h3 style="color: white; margin-top: 10px;">Solde actuel</h3>
            <p style="font-size: 48px; font-weight: bold; color: white; margin: 10px 0;"><?php echo number_format($compte['solde'], 2, ',', ' '); ?> Ar</p>
        </div>
        
        <div class="section" style="margin-top: 0;">
            <h2><i class="fas fa-history"></i> Historique des transactions</h2>
            
            <?php if(empty($historique)): ?>
                <div class="info-box" style="margin-top: 20px;">
                    <i class="fas fa-info-circle"></i>
                    <p>Aucune transaction pour le moment.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="historique-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Compte</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($historique as $transac): ?>
                                <?php 
                                    $estEmetteur = ($transac['compte_source'] == $_SESSION['compte_id']);
                                    $type = $estEmetteur ? 'Virement émis' : 'Virement reçu';
                                    $compteNom = $estEmetteur ? 'Vers: ' . $transac['destination_titulaire'] : 'De: ' . $transac['source_titulaire'];
                                    $montantClasse = $estEmetteur ? 'montant-negatif' : 'montant-positif';
                                    $signe = $estEmetteur ? '- ' : '+ ';
                                ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($transac['date_transfert'])); ?></td>
                                    <td><?php echo $type; ?></td>
                                    <td><?php echo htmlspecialchars($compteNom); ?></td>
                                    <td class="<?php echo $montantClasse; ?>">
                                        <?php echo $signe . number_format($transac['montant'], 2, ',', ' ') . ' €'; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="info-box" style="margin-top: 20px;">
            <i class="fas fa-shield-alt"></i>
            <p>Besoin d'effectuer un virement ? Rendez-vous sur la page <a href="index.php" style="color: #10b981;">Virements</a>.</p>
        </div>
    </div>
</div>