function afficherMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.textContent = message;
    messageDiv.className = `message ${type}`;
    
    setTimeout(() => {
        messageDiv.className = 'message';
    }, 5000);
}

const formCreation = document.getElementById('formCreationCompte');
if (formCreation) {
    formCreation.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const data = {
            action: 'creer_compte',
            titulaire: document.getElementById('titulaire').value,
            solde_initial: parseFloat(document.getElementById('solde_initial').value),
            mot_de_passe: document.getElementById('mot_de_passe_admin').value
        };
        
        try {
            const response = await fetch('admin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.succes) {
                afficherMessage(result.message, 'succes');
                setTimeout(() => location.reload(), 2000);
            } else {
                afficherMessage(result.message, 'erreur');
            }
        } catch (error) {
            afficherMessage('Erreur lors de la création du compte', 'erreur');
        }
    });
}

const formVirement = document.getElementById('formVirement');
if (formVirement) {
    formVirement.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const data = {
            action: 'effectuer_virement',
            source_id: parseInt(document.getElementById('source_id').value),
            destination_id: parseInt(document.getElementById('destination_id').value),
            montant: parseFloat(document.getElementById('montant').value),
            mot_de_passe: document.getElementById('mot_de_passe_virement').value
        };
        
        try {
            const response = await fetch('index.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.succes) {
                afficherMessage(result.message, 'succes');
                setTimeout(() => location.reload(), 2000);
            } else {
                afficherMessage(result.message, 'erreur');
            }
        } catch (error) {
            afficherMessage('Erreur lors du virement', 'erreur');
        }
    });
}