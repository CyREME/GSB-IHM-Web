<?php
/**
 * Vue : Tableau de bord du Comptable
 * Intègre la Modale globale pour les confirmations et le tableau des fiches
 */
?>
<div style="display: flex; flex-direction: column; gap: 2rem;">

    <div style="display: flex; gap: 2rem; align-items: flex-start;">
        <div style="width: 350px;">
            <div class="card-saas" style="height: auto;">
                <div class="card-saas-header">
                    <h2 style="margin: 0; font-size: 1.1rem; font-weight: 800;">🔍 Recherche de fiche</h2>
                </div>
                <div class="card-saas-body">
                    <form action="index.php?uc=comptable&action=voirTableauBord" method="post" id="formChoix">
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label>Visiteur</label>
                            <select name="lstVisiteur" onchange="this.form.submit()" style="width: 100%; padding: 0.8rem; border: 2px solid var(--border-color); border-radius: 10px; font-weight: 600; cursor: pointer;">
                                <option value="">Sélectionner un visiteur...</option>
                                <?php foreach ($lesVisiteurs as $v): ?>
                                    <option value="<?= $v['id'] ?>" <?= ($idVisiteurSel == $v['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($v['nom'] . ' ' . $v['prenom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Mois</label>
                            <select name="lstMois" onchange="this.form.submit()" style="width: 100%; padding: 0.8rem; border: 2px solid var(--border-color); border-radius: 10px; font-weight: 600; cursor: pointer;" <?= empty($lesMois) ? 'disabled' : '' ?>>
                                <?php if(empty($lesMois)): ?>
                                    <option>Aucun mois disponible</option>
                                <?php else: ?>
                                    <?php foreach ($lesMois as $m): ?>
                                        <option value="<?= $m['anneeMois'] ?>" <?= ($moisSel == $m['anneeMois']) ? 'selected' : '' ?>>
                                            <?= substr($m['anneeMois'], 4, 2) . '/' . substr($m['anneeMois'], 0, 4) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($peutMettreEnPaiement && !empty($fichesValidees)): ?>
            <div class="card-saas" style="height: auto; border: 2px solid var(--success); margin-top: 1.5rem;">
                <div class="card-saas-body" style="text-align: center;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 10px; color: var(--success); font-weight: 800;">Mise en paiement</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">
                        <strong><?= count($fichesValidees) ?></strong> fiche(s) en attente de paiement.
                    </p>
                    <form method="post" action="index.php?uc=comptable&action=mettreEnPaiement" id="formPaiementGlobal1">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <button type="button" class="btn-main" style="width: 100%; background: var(--success);" onclick="showGsbConfirm('💳 Paiement global', 'Confirmez-vous la mise en paiement globale de TOUTES les fiches validées ?', () => document.getElementById('formPaiementGlobal1').submit());">
                            Mettre en paiement
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="card-saas" style="flex: 1;">
            <?php if ($laFiche): ?>
                <div class="card-saas-header">
                    <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800;">Détail de la fiche</h2>
                    <span class="badge-etat" style="background: var(--primary); color: white;">
                        <?= htmlspecialchars($laFiche['idEtat'] === 'CL' ? 'Clôturée' : $laFiche['etatLibelle']) ?>
                    </span>
                </div>
                
                <form action="index.php?uc=comptable&action=validerFraisSend" method="post" style="display: flex; flex-direction: column; flex: 1;">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="idVisiteur" value="<?= htmlspecialchars($idVisiteurSel) ?>">
                    <input type="hidden" name="anneeMois" value="<?= htmlspecialchars($moisSel) ?>">
                    
                    <div class="card-saas-body">
                        <h3 style="font-size: 0.85rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 15px;">Frais au forfait</h3>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr) auto; gap: 1.5rem; margin-bottom: 2.5rem; background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border-color); align-items: end;">
                            <div class="form-group" style="margin-bottom: 0;"><label>Repas midi</label><input type="number" name="repas" value="<?= htmlspecialchars($repas) ?>" min="0" <?= !$peutValider ? 'readonly style="background:#e2e8f0; color:#64748b;"' : '' ?>></div>
                            <div class="form-group" style="margin-bottom: 0;"><label>Nuitées</label><input type="number" name="nuitee" value="<?= htmlspecialchars($nuitee) ?>" min="0" <?= !$peutValider ? 'readonly style="background:#e2e8f0; color:#64748b;"' : '' ?>></div>
                            <div class="form-group" style="margin-bottom: 0;"><label>Étape</label><input type="number" name="etape" value="<?= htmlspecialchars($etape) ?>" min="0" <?= !$peutValider ? 'readonly style="background:#e2e8f0; color:#64748b;"' : '' ?>></div>
                            <div class="form-group" style="margin-bottom: 0;"><label>Kilomètres</label><input type="number" name="km" value="<?= htmlspecialchars($km) ?>" min="0" <?= !$peutValider ? 'readonly style="background:#e2e8f0; color:#64748b;"' : '' ?>></div>
                            
                            <div style="background: var(--primary); padding: 0.8rem 1.5rem; border-radius: 10px; text-align: center; color: white; box-shadow: 0 4px 12px rgba(0,86,179,0.2); height: 46px; display: flex; flex-direction: column; justify-content: center;">
                                <span style="font-size: 0.65rem; text-transform: uppercase; font-weight: 700; opacity: 0.9; margin-bottom: 2px;">Montant Total</span>
                                <span style="font-size: 1.2rem; font-weight: 900;"><?= isset($laFiche['montantTotal']) ? number_format($laFiche['montantTotal'], 2, ',', ' ') . ' €' : '0,00 €' ?></span>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem;">
                            <div class="form-group">
                                <label>Justificatifs déclarés</label>
                                <input type="number" name="nbJustificatifs" value="<?= htmlspecialchars($laFiche['nbJustificatifs']) ?>" min="0" <?= !$peutValider ? 'readonly style="background:#e2e8f0; color:#64748b;"' : '' ?> style="font-size: 2rem; text-align: center; height: 70px;">
                            </div>
                            
                            <div>
                                <label style="font-weight: 700; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.6rem; display: block;">Pièces jointes numériques</label>
                                <div style="background: #f1f5f9; border: 2px dashed var(--border-color); border-radius: 12px; padding: 1rem; min-height: 120px; display: flex; gap: 1rem; flex-wrap: wrap;">
                                    <?php if (!empty($laFiche['cheminJustificatif'])): 
                                        foreach (explode(',', $laFiche['cheminJustificatif']) as $img): 
                                            $img = trim($img); if(empty($img)) continue; ?>
                                        <a href="index.php?uc=voirImage&nom=<?= $img ?>" target="_blank" style="width: 90px; height: 90px; border-radius: 8px; overflow: hidden; border: 2px solid var(--primary); display: block; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                            <img src="index.php?uc=voirImage&nom=<?= $img ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                        </a>
                                    <?php endforeach; else: ?>
                                        <p style="color: var(--text-muted); width: 100%; text-align: center; align-self: center; font-style: italic;">Aucun justificatif joint</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($peutValider): ?>
                        <div style="padding: 1.5rem 2rem; border-top: 1px solid var(--border-color); background: #f8fafc; display: flex; justify-content: flex-end; align-items: center; gap: 1.5rem;">
                            <div class="form-group" style="margin: 0; display: flex; align-items: center; gap: 10px;">
                                <label style="margin: 0;">Action :</label>
                                <select name="situation" style="padding: 0.8rem 1.5rem; border-radius: 8px; border: 2px solid var(--border-color); font-weight: 700; cursor: pointer; outline: none;">
                                    <option value="VA" <?= $laFiche['idEtat'] == 'VA' ? 'selected' : '' ?>>✅ Valider la fiche</option>
                                    <option value="CR" <?= $laFiche['idEtat'] == 'CR' ? 'selected' : '' ?>>⏳ Maintenir en saisie</option>
                                </select>
                            </div>
                            <button type="button" class="btn-main" onclick="showGsbConfirm('💾 Enregistrement', 'Voulez-vous vraiment appliquer ces modifications à la fiche ?', () => this.form.submit());">Enregistrer</button>
                        </div>
                    <?php else: ?>
                        <div style="padding: 1.5rem 2rem; border-top: 1px solid var(--border-color); background: #fef3c7; text-align: center; color: #92400e; font-size: 0.95rem; font-weight: 600;">
                            ⚠️ Cette fiche ne peut pas être modifiée actuellement (Hors délai de validation ou déjà traitée).
                        </div>
                    <?php endif; ?>
                </form>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-muted); padding: 4rem;">
                    <div style="font-size: 4rem; opacity: 0.2; margin-bottom: 1rem;">🗂️</div>
                    <p style="font-size: 1.1rem; font-weight: 600;">Veuillez sélectionner un visiteur et un mois</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-saas" style="height: auto;">
        <div class="card-saas-header" style="background-color: rgba(16, 185, 129, 0.05); border-bottom: 2px solid var(--success);">
            <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: var(--success);">💳 Fiches Validées en attente de paiement</h2>
            
            <?php if ($peutMettreEnPaiement && !empty($fichesValidees)): ?>
                <form method="post" action="index.php?uc=comptable&action=mettreEnPaiement" style="margin: 0;" id="formPaiementGlobal2">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="button" class="btn-main" style="background: var(--success);" onclick="showGsbConfirm('💳 Paiement global', 'Confirmez-vous la mise en paiement globale de TOUTES les fiches listées ci-dessous ?', () => document.getElementById('formPaiementGlobal2').submit());">
                        Mettre en paiement (<?= count($fichesValidees) ?>)
                    </button>
                </form>
            <?php else: ?>
                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">
                    <?= empty($fichesValidees) ? 'Aucune fiche en attente' : 'La mise en paiement globale n\'est possible qu\'à partir du 20 du mois.' ?>
                </span>
            <?php endif; ?>
        </div>
        
        <div class="card-saas-body">
            <?php if (empty($fichesValidees)): ?>
                <div style="text-align: center; color: var(--text-muted); font-style: italic; padding: 2rem;">
                    Toutes les fiches validées ont été traitées.
                </div>
            <?php else: ?>
                <table style="margin: 0;">
                    <thead>
                        <tr>
                            <th>Visiteur</th>
                            <th>Période</th>
                            <th>Montant Total</th>
                            <th>État</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fichesValidees as $fv): 
                            $moisAffiche = substr($fv['anneeMois'], 4, 2) . '/' . substr($fv['anneeMois'], 0, 4);
                            $montant = isset($fv['montantTotal']) ? number_format($fv['montantTotal'], 2, ',', ' ') . ' €' : '0,00 €';
                        ?>
                        <tr>
                            <td style="font-weight: 700;"><?= htmlspecialchars($fv['nom'] . ' ' . $fv['prenom']) ?></td>
                            <td><?= $moisAffiche ?></td>
                            <td><strong style="color: var(--primary);"><?= $montant ?></strong></td>
                            <td><span class="badge-etat" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">Validée</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_GET['err'])): ?>
        <?php if ($_GET['err'] === 'hors_delai_val'): ?>
            showGsbModal("❌ Action impossible", "La modification et la validation d'une fiche ne sont possibles qu'entre le 10 et le 20 du mois.", "danger");
        <?php elseif ($_GET['err'] === 'hors_delai_paiement'): ?>
            showGsbModal("❌ Action impossible", "La mise en paiement globale n'est possible qu'à partir du 20 du mois.", "danger");
        <?php elseif ($_GET['err'] === 'csrf'): ?>
            showGsbModal("❌ Erreur de sécurité", "Votre session a expiré ou la requête est invalide.", "danger");
        <?php endif; ?>
        
        window.history.replaceState({}, document.title, "index.php?uc=comptable&action=voirTableauBord" + 
            "<?= $idVisiteurSel ? '&lstVisiteur='.$idVisiteurSel : '' ?>" + 
            "<?= $moisSel ? '&lstMois='.$moisSel : '' ?>");

    <?php elseif (isset($_GET['success'])): ?>
        <?php if ($_GET['success'] === 'fiche_validee'): ?>
            showGsbModal("✅ Sauvegarde réussie", "Les modifications de la fiche ont bien été enregistrées.", "success");
        <?php elseif ($_GET['success'] === 'paiement_ok'): ?>
            showGsbModal("✅ Paiement effectué", "<strong><?= isset($_GET['nb']) ? (int)$_GET['nb'] : 0 ?></strong> fiche(s) ont été passées en paiement avec succès.", "success");
        <?php endif; ?>
        
        window.history.replaceState({}, document.title, "index.php?uc=comptable&action=voirTableauBord" + 
            "<?= $idVisiteurSel ? '&lstVisiteur='.$idVisiteurSel : '' ?>" + 
            "<?= $moisSel ? '&lstMois='.$moisSel : '' ?>");
    <?php endif; ?>
});
</script>