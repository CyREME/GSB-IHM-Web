<?php
/**
 * Vue : Liste des fiches (Visiteur)
 * Rétablissement du design SaaS centré
 */
?>
<div class="card-saas">
    <div class="card-saas-header">
        <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800;">📁 Mes fiches de frais</h2>
        <a href="index.php?uc=visiteur&action=add" class="btn-main" style="background: #10b981; padding: 0.6rem 1.5rem;">+ Nouvelle fiche</a>
    </div>
    
    <div class="card-saas-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">Période</th>
                        <th style="width: 25%;">Montant total</th>
                        <th style="width: 30%;">État actuel</th>
                        <th style="width: 25%; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lesFiches as $fiche): 
                        $annee = substr($fiche['anneeMois'], 0, 4);
                        $mois = substr($fiche['anneeMois'], 4, 2);
                        $moisAffiche = $mois . '/' . $annee;
                        
                        $color = "#64748b";
                        if ($fiche['idEtat'] === 'VA' || $fiche['idEtat'] === 'RB') $color = "#10b981";
                        if ($fiche['idEtat'] === 'CR') $color = "#f59e0b";
                        if ($fiche['idEtat'] === 'NV') $color = "#ef4444";
                        
                        // CORRECTION : Forcer l'affichage de "Clôturée" pour l'état CL
                        $libelleEtat = $fiche['idEtat'] === 'CL' ? 'Clôturée' : ($fiche['etatLibelle'] ?? $fiche['idEtat']);
                    ?>
                    <tr>
                        <td style="font-weight: 700;"><?= htmlspecialchars($moisAffiche) ?></td>
                        <td>
                            <strong style="color: var(--primary);">
                                <?= isset($fiche['montantTotal']) ? number_format($fiche['montantTotal'], 2, ',', ' ') . ' €' : '0,00 €' ?>
                            </strong>
                        </td>
                        <td>
                            <span class="badge-etat" style="background-color: <?= $color ?>15; color: <?= $color ?>;">
                                <?= htmlspecialchars($libelleEtat) ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                <a href="index.php?uc=visiteur&action=suivis&id=<?= $fiche['idVisiteur'] ?>&anneeMois=<?= $fiche['anneeMois'] ?>" 
                                   class="btn-main" style="padding: 6px 15px; font-size: 0.8rem;">Consulter</a>
                                <?php if ($fiche['idEtat'] === 'CR' || $fiche['idEtat'] === 'NV'): ?>
                                    <a href="index.php?uc=visiteur&action=edit&id=<?= $fiche['idVisiteur'] ?>&anneeMois=<?= $fiche['anneeMois'] ?>" 
                                       class="btn-main" style="padding: 6px 15px; font-size: 0.8rem; background: #f59e0b;">Modifier</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>