<?php 
/**
 * Vue : Suivi détaillé SaaS
 */
if (isset($erreur)): 
?>
    <div class="card-saas" style="border-color: var(--color-danger); text-align: center; padding: 2rem;">
        <h3 style="color: var(--color-danger);">⚠️ <?= htmlspecialchars($erreur) ?></h3>
        <a href="index.php" class="btn-main" style="margin-top: 1rem; display: inline-flex;">Retour à l'accueil</a>
    </div>
<?php else: 
    // CORRECTION : Forcer l'affichage
    $libelleEtat = $laFiche['idEtat'] === 'CL' ? 'Clôturée' : $laFiche['etatLibelle'];
?>
    <div class="card-saas">
        <div class="card-saas-header">
            <h2 style="margin: 0; font-size: 1.1rem; font-weight: 800;">🔍 Détail de la fiche : <span style="color: var(--primary);"><?= htmlspecialchars($moisAffichage) ?></span></h2>
            <div class="badge-etat" style="background: var(--primary); color: white; padding: 5px 15px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;">
                <?= htmlspecialchars($libelleEtat) ?>
            </div>
        </div>

        <div class="card-saas-body">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr) 200px; gap: 1rem; margin-bottom: 2rem;">
                <div style="background: #f8fafc; padding: 1.2rem; border-radius: 12px; text-align: center; border: 1px solid var(--border-color);">
                    <small style="text-transform: uppercase; font-weight: 700; color: var(--text-muted); font-size: 0.65rem;">Repas</small>
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-main);"><?= $repas ?></div>
                </div>
                <div style="background: #f8fafc; padding: 1.2rem; border-radius: 12px; text-align: center; border: 1px solid var(--border-color);">
                    <small style="text-transform: uppercase; font-weight: 700; color: var(--text-muted); font-size: 0.65rem;">Nuitées</small>
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-main);"><?= $nuitee ?></div>
                </div>
                <div style="background: #f8fafc; padding: 1.2rem; border-radius: 12px; text-align: center; border: 1px solid var(--border-color);">
                    <small style="text-transform: uppercase; font-weight: 700; color: var(--text-muted); font-size: 0.65rem;">Étape</small>
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-main);"><?= $etape ?></div>
                </div>
                <div style="background: #f8fafc; padding: 1.2rem; border-radius: 12px; text-align: center; border: 1px solid var(--border-color);">
                    <small style="text-transform: uppercase; font-weight: 700; color: var(--text-muted); font-size: 0.65rem;">KM</small>
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-main);"><?= $km ?></div>
                </div>
                <div style="background: var(--primary); padding: 1.2rem; border-radius: 12px; text-align: center; color: white; box-shadow: 0 4px 12px rgba(0,86,179,0.2);">
                    <small style="text-transform: uppercase; font-weight: 700; font-size: 0.65rem; opacity: 0.8;">Total estimé</small>
                    <div style="font-size: 1.5rem; font-weight: 900;"><?= number_format($laFiche['montantTotal'] ?? 0, 2, ',', ' ') ?> €</div>
                </div>
            </div>

            <?php if (!empty($laFiche['cheminJustificatif'])): ?>
                <h3 style="font-size: 0.85rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); margin-bottom: 1rem;">📸 Justificatifs numériques</h3>
                <div style="display: flex; gap: 1.2rem; flex-wrap: wrap; background: #f1f5f9; padding: 1.5rem; border-radius: 16px; border: 2px dashed var(--border-color);">
                    <?php 
                    $images = explode(',', $laFiche['cheminJustificatif']);
                    foreach ($images as $img): if(empty(trim($img))) continue;
                    ?>
                        <a href="index.php?uc=voirImage&nom=<?= trim($img) ?>" target="_blank" style="width: 130px; height: 130px; border-radius: 12px; overflow: hidden; border: 2px solid white; box-shadow: var(--shadow);">
                            <img src="index.php?uc=voirImage&nom=<?= trim($img) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; color: var(--text-muted); padding: 2rem; border: 1px dashed var(--border-color); border-radius: 12px;">
                    Aucun justificatif joint à cette fiche.
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>