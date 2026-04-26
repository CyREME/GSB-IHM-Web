<?php
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirListe';
$roleClass = isset($_SESSION['role']) ? 'role-' . $_SESSION['role'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSB - Gestion des Frais</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="<?= $roleClass ?>">

<div id="gsb-modal-overlay">
    <div id="gsb-modal">
        <div class="modal-header" id="modal-header">
            <span id="modal-icon">✕</span>
            <span id="modal-title">Notification</span>
        </div>
        <div class="modal-body" id="modal-body"></div>
        <div class="modal-footer" id="modal-footer">
            <button class="btn-main" onclick="closeGsbModal()" style="padding: 0.6rem 2.5rem;">Compris</button>
        </div>
    </div>
</div>

<header>
    <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <div class="logo">
            <a href="index.php"><img src="assets/img/logo.png" alt="GSB" style="height: 40px;"></a>
        </div>
        <?php if (isset($_SESSION['role'])): ?>
        <div style="display: flex; align-items: center; gap: 30px;">
            <div style="text-align: right; line-height: 1.3;">
                <span style="font-weight: 700; font-size: 1rem; color: var(--text-main);"><?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?></span><br>
                <span style="background: var(--primary); color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.65rem; text-transform: uppercase; font-weight: 800;">
                    <?= $_SESSION['role'] === 'V' ? 'Visiteur' : ($_SESSION['role'] === 'C' ? 'Comptable' : 'Administrateur') ?>
                </span>
            </div>
            <?php if (!in_array($action, ['voirListe', 'connexion', 'voirTableauBord'])): ?>
                <a href="index.php" style="text-decoration: none; font-size: 0.85rem; color: var(--text-muted); font-weight: 700;">← Retour</a>
            <?php endif; ?>
            <a href="index.php?uc=connexion&action=deconnexion" style="background: #ef4444; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: 700;">Déconnexion</a>
        </div>
        <?php endif; ?>
    </div>
</header>

<script>
    // 1. Fonction pour fermer la modale
    function closeGsbModal() {
        const overlay = document.getElementById('gsb-modal-overlay');
        const modal = document.getElementById('gsb-modal');
        modal.style.transform = 'translateY(20px)';
        setTimeout(() => { overlay.style.display = 'none'; }, 200);
    }

    // 2. Modale d'Information (Erreur, Succès)
    function showGsbModal(titre, message, type = 'warning') {
        const overlay = document.getElementById('gsb-modal-overlay');
        const modal = document.getElementById('gsb-modal');
        const icon = document.getElementById('modal-icon');
        const footer = document.getElementById('modal-footer');
        
        document.getElementById('modal-title').innerText = titre;
        document.getElementById('modal-body').innerHTML = message;
        
        modal.className = '';
        modal.classList.add('modal-' + type);
        icon.innerText = (type === 'success') ? '✓' : (type === 'danger' ? '✕' : '!');
        
        // Un seul bouton "Compris"
        footer.innerHTML = `<button class="btn-main" onclick="closeGsbModal()" style="padding: 0.6rem 2.5rem;">Compris</button>`;
        
        overlay.style.display = 'flex';
        setTimeout(() => { modal.style.transform = 'translateY(0)'; }, 10);
    }

    // 3. Modale de Confirmation (Annuler / Confirmer)
    function showGsbConfirm(titre, message, onConfirmCallback) {
        const overlay = document.getElementById('gsb-modal-overlay');
        const modal = document.getElementById('gsb-modal');
        const icon = document.getElementById('modal-icon');
        const footer = document.getElementById('modal-footer');
        
        document.getElementById('modal-title').innerText = titre;
        document.getElementById('modal-body').innerHTML = message;
        
        modal.className = ''; 
        modal.classList.add('modal-warning');
        icon.innerText = '?';
        
        // Deux boutons d'action
        footer.innerHTML = `
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button class="btn-main" onclick="closeGsbModal()" style="background: var(--text-muted);">Annuler</button>
                <button class="btn-main" id="btn-modal-confirm" style="background: var(--primary);">Confirmer l'action</button>
            </div>
        `;
        
        // Lancement de l'action si confirmation
        document.getElementById('btn-modal-confirm').onclick = function() {
            closeGsbModal();
            if (typeof onConfirmCallback === 'function') {
                onConfirmCallback();
            }
        };
        
        overlay.style.display = 'flex';
        setTimeout(() => { modal.style.transform = 'translateY(0)'; }, 10);
    }
</script>
</body>
</html>