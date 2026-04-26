<div class="container-lg mt-2">
    <h1 style="text-align: center; margin-bottom: 25px;">Espace Comptable</h1>

    <?php 
    // Affichage des messages de succès
    if (isset($_GET['success'])): 
    ?>
        <div style='background-color: var(--color-success); color: white; padding: 15px; border-radius: var(--border-radius-md); box-shadow: var(--box-shadow); text-align: center; margin-bottom: 20px;'>
            <?php if ($_GET['success'] === 'fiche'): ?>
                <strong>Succès :</strong> La fiche a bien été mise à jour !
            <?php elseif ($_GET['success'] === 'paiement'): ?>
                <strong>Succès :</strong> <?= htmlspecialchars($_GET['nb'] ?? '0') ?> fiche(s) validée(s) ont bien été mises en paiement (Remboursées).
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card mb-3">
        <h2 class="mb-3">Validation des frais par visiteur</h2>

        <form action="index.php?uc=comptable&action=voirTableauBord" method="post" id="formChoixVisiteur" class="mb-3">
            <div class="d-flex" style="gap: 20px; max-width: 600px;">
                <div class="form-group" style="flex: 1;">
                    <label for="lstVisiteur">Choisir le visiteur :</label>
                    <select name="lstVisiteur" id="lstVisiteur" onchange="document.getElementById('formChoixVisiteur').submit();">
                        <option value="">-- Sélectionnez un visiteur --</option>
                        <?php foreach ($lesVisiteurs as $unVisiteur): ?>
                            <option value="<?= htmlspecialchars($unVisiteur['id']) ?>" <?= ($idVisiteurSel == $unVisiteur['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($unVisiteur['nom'] . ' ' . $unVisiteur['prenom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="lstMois">Mois :</label>
                    <select name="lstMois" id="lstMois" onchange="document.getElementById('formChoixVisiteur').submit();" <?= empty($lesMois) ? 'disabled' : '' ?>>
                        <option value="">-- Sélectionnez un mois --</option>
                        <?php foreach ($lesMois as $unMois): 
                            $affichageMois = substr($unMois['anneeMois'], 4, 2) . '/' . substr($unMois['anneeMois'], 0, 4);
                        ?>
                            <option value="<?= htmlspecialchars($unMois['anneeMois']) ?>" <?= ($moisSel == $unMois['anneeMois']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($affichageMois) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>

        <?php if ($laFiche): ?>
        <form action="index.php?uc=comptable&action=validerFraisSend" method="post">
            <input type="hidden" name="idVisiteur" value="<?= htmlspecialchars($idVisiteurSel) ?>">
            <input type="hidden" name="anneeMois" value="<?= htmlspecialchars($moisSel) ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <h3 class="mt-3 mb-2" style="font-size: 1.2rem; color: #555;">Frais au forfait</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Repas midi</th>
                            <th>Nuitée</th>
                            <th>Etape</th>
                            <th>Km</th>
                            <th style="width: 450px;">Situation de la fiche</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="number" name="repas" value="<?= htmlspecialchars($repas) ?>" style="width: 70px;"></td>
                            <td><input type="number" name="nuitee" value="<?= htmlspecialchars($nuitee) ?>" style="width: 70px;"></td>
                            <td><input type="number" name="etape" value="<?= htmlspecialchars($etape) ?>" style="width: 70px;"></td>
                            <td><input type="number" name="km" value="<?= htmlspecialchars($km) ?>" style="width: 70px;"></td>
                            <td>
                                <div class="d-flex align-center" style="gap: 15px; flex-wrap: nowrap; white-space: nowrap;">
                                    <div>
                                        <input type="radio" id="valide" name="situation" value="VA" <?= ($laFiche['idEtat'] == 'VA') ? 'checked' : '' ?>>
                                        <label for="valide" style="display:inline; font-weight:600; margin-left:5px; color: var(--color-success);">Validée</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="nonvalide" name="situation" value="NV" <?= ($laFiche['idEtat'] == 'NV') ? 'checked' : '' ?>>
                                        <label for="nonvalide" style="display:inline; font-weight:600; margin-left:5px; color: var(--color-danger);">Non Valide (À corriger)</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="encours" name="situation" value="CR" <?= ($laFiche['idEtat'] == 'CR' || $laFiche['idEtat'] == 'CL') ? 'checked' : '' ?>>
                                        <label for="encours" style="display:inline; font-weight:normal; margin-left:5px;">En cours / Fermée</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($laFiche['cheminJustificatif'])): ?>
                <div class="mt-3" style="padding: 20px; background-color: #fdfdfd; border-radius: 8px; border: 1px solid #eee;">
                    <h4 style="color: var(--color-primary); margin-bottom: 15px;">Documents joints :</h4>
                    <div class="d-flex" style="gap: 20px; flex-wrap: wrap;">
                        <?php 
                        $images = explode(',', $laFiche['cheminJustificatif']);
                        foreach ($images as $img): 
                            if(empty(trim($img))) continue;
                        ?>
                            <div style="text-align: center;">
                                <a href="index.php?uc=voirImage&nom=<?= trim($img) ?>" target="_blank">
                                    <img src="index.php?uc=voirImage&nom=<?= trim($img) ?>" 
                                        alt="Justificatif"
                                        style="width: 120px; height: 120px; object-fit: cover; border: 2px solid var(--color-primary); border-radius: var(--border-radius-md); box-shadow: var(--box-shadow-light); transition: transform 0.2s;">
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-3">
                <div class="d-flex align-center justify-between" style="gap: 10px; margin-bottom: 15px;">
                    <div class="d-flex align-center" style="gap: 10px;">
                        <label for="nbJustificatifs" style="margin-bottom:0;">Nb Justificatifs :</label>
                        <input type="number" id="nbJustificatifs" name="nbJustificatifs" value="<?= htmlspecialchars($nbJustificatifs) ?>" style="width: 80px;">
                    </div>
                    
                    <?php if ($peutValider): ?>
                        <button type="submit" class="btn btn-primary">💾 Enregistrer la validation</button>
                    <?php endif; ?>
                </div>
                
                <?php if (!$peutValider): ?>
                    <div style="color: var(--color-danger); font-weight: 500; padding: 12px; border: 1px solid currentColor; border-radius: 5px; background-color: rgba(220, 53, 69, 0.05); font-size: 0.9rem; line-height: 1.4;">
                        <?php if ($moisSel >= date('Ym')): ?>
                            <i class="fas fa-info-circle"></i> ⏳ <strong>Action impossible :</strong> Cette fiche concerne le mois en cours. Vous ne pourrez la valider qu'à partir du 10 du mois prochain.
                        <?php elseif (date('d') < 10 || date('d') > 20): ?>
                            <i class="fas fa-exclamation-triangle"></i> ⏳ <strong>Hors délai :</strong> La validation n'est autorisée qu'entre le 10 et le 20 du mois.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </form>
        <?php elseif ($idVisiteurSel && !$moisSel): ?>
            <div style="background-color: #f8d7da; color: #842029; padding: 15px; border-radius: 5px; margin-top: 20px;">
                Ce visiteur n'a aucune fiche de frais.
            </div>
        <?php endif; ?>
    </div>

    <div class="card" style="background-color: var(--color-background); border: 1px dashed var(--color-border); text-align: center; margin-bottom: 20px;">
        <h3 style="color: #555; margin-bottom: 15px;">Action globale</h3>
        <p style="color: #666; margin-bottom: 20px;">Permet de passer toutes les fiches actuellement "Validées" en état "Remboursé".</p>
        
        <form method="post" action="index.php?uc=comptable&action=mettreEnPaiement">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <?php if (!$peutMettreEnPaiement): ?>
                <div style="color: var(--color-danger); font-weight: 600; margin-top: 10px;">
                    ⏳ Bloqué : La mise en paiement s'effectue à partir du 20 du mois.
                </div>
            <?php else: ?>
                <button type="submit" class="btn btn-success" style="padding: 12px 25px; font-size: 1.1rem;" onclick="return confirm('Procéder à la mise en paiement globale ?');">
                    💳 Mettre en paiement toutes les fiches validées
                </button>
            <?php endif; ?>
        </form>
    </div>

    <div class="card mb-3">
        <h3 style="color: var(--color-primary); margin-bottom: 15px; font-size: 1.3rem;">📋 Liste des fiches en attente de paiement</h3>
        
        <?php if (empty($fichesValidees)): ?>
            <div class="text-center p-3" style="background-color: var(--color-background); border-radius: 8px; color: #666;">
                <p>Aucune fiche n'est actuellement à l'état "Validée".</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Visiteur</th>
                            <th class="text-center">Mois</th>
                            <th class="text-center">Montant calculé</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fichesValidees as $fv): 
                            $moisAffiche = substr($fv['anneeMois'], 4, 2) . '/' . substr($fv['anneeMois'], 0, 4);
                        ?>
                        <tr>
                            <td style="font-weight: 500;"><?= htmlspecialchars($fv['nom'] . ' ' . $fv['prenom']) ?></td>
                            <td class="text-center"><?= $moisAffiche ?></td>
                            <td class="text-center">
                                <strong style="color: var(--color-primary);">
                                    <?php 
                                    // CORRECTION LIGNE 190 : On utilise montantTotal calculé dynamiquement par le Model
                                    echo htmlspecialchars($fv['montantTotal'] ?? '0.00') . ' €'; 
                                    ?>
                                </strong>
                            </td>
                            <td class="text-center">
                                <a href="index.php?uc=comptable&action=voirTableauBord&lstVisiteur=<?= $fv['idVisiteur'] ?>&lstMois=<?= $fv['anneeMois'] ?>" class="btn btn-warning" style="padding: 5px 12px; font-size: 0.85rem;">Voir la fiche</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Logique AJAX pour la validation
const formValide = document.querySelector('form[action*="validerFraisSend"]');
if(formValide) {
    formValide.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        
        btn.innerHTML = "⏳ Enregistrement...";
        btn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            btn.innerHTML = "✅ Enregistré !";
            btn.style.backgroundColor = "var(--color-success)";
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.backgroundColor = "";
                btn.disabled = false;
            }, 2000);
        })
        .catch(error => alert("Erreur de connexion."));
    });
}
</script>