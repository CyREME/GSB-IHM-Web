<?php
/**
 * Vue : Formulaire Création/Modification d'un visiteur
 */
?>
<div style="display: flex; justify-content: center; align-items: flex-start; padding-top: 2rem;">
    <div class="card-saas" style="width: 100%; max-width: 800px; height: auto;">
        
        <div class="card-saas-header">
            <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800;">👤 <?= !empty($v_id) ? 'Modifier l\'utilisateur' : 'Créer un utilisateur' ?></h2>
        </div>
        
        <form action="index.php?uc=administrateur&action=editSend" method="post" style="display: flex; flex-direction: column; flex: 1;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="card-saas-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; background: #f8fafc; padding: 2rem; border-radius: 12px; border: 1px solid var(--border-color);">
                    
                    <div class="form-group">
                        <label>Identifiant (ID)</label>
                        <input type="text" name="id" value="<?= htmlspecialchars($v_id) ?>" <?= !empty($v_id) ? 'readonly style="background:#e2e8f0; color:#64748b;"' : 'required' ?>>
                    </div>
                    
                    <div class="form-group">
                        <label>Rôle de l'utilisateur</label>
                        <select name="idRole" style="width: 100%; padding: 0.8rem; border: 2px solid var(--border-color); border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 1rem;">
                            <option value="V" <?= ($v_idRole === 'V') ? 'selected' : ''?>>Visiteur</option>
                            <option value="C" <?= ($v_idRole === 'C') ? 'selected' : ''?>>Comptable</option>
                            <option value="A" <?= ($v_idRole === 'A') ? 'selected' : ''?>>Administrateur</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($v_nom) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($v_prenom) ?>" required>
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label>Adresse complète</label>
                        <input type="text" name="adresse" value="<?= htmlspecialchars($v_adresse) ?>">
                    </div>

                    <div class="form-group">
                        <label>Code Postal</label>
                        <input type="text" name="cp" value="<?= htmlspecialchars($v_cp) ?>">
                    </div>

                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?= htmlspecialchars($v_ville) ?>">
                    </div>

                    <div class="form-group">
                        <label>Date d'embauche</label>
                        <input type="date" name="dateEmbauche" value="<?= htmlspecialchars($v_dateEmbauche) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Login de connexion</label>
                        <input type="text" name="login" value="<?= htmlspecialchars($v_login) ?>" required>
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label>Nouveau mot de passe (Crypté en base)</label>
                        <input type="password" name="mdp" placeholder="Saisir le mot de passe" required>
                    </div>
                </div>
            </div>
            
            <div style="padding: 1.5rem 2rem; border-top: 1px solid var(--border-color); background: #f8fafc; text-align: right;">
                <button type="submit" class="btn-main">💾 Sauvegarder</button>
            </div>
        </form>

    </div>
</div>