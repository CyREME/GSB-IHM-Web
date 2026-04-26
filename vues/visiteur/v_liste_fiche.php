<?php
/**
 * Vue : Liste des fiches (Visiteur)
 * Logique : Affichage du montant validé si disponible, sinon "En attente".
 */
?>
<div class="card" style="display: flex; flex-direction: column; height: 100%;">
    <div class="d-flex justify-between align-center mb-3" style="flex-shrink: 0;">
        <h2 style="margin: 0; font-size: 1.2rem;">Mes fiches de frais</h2>
        <a href="index.php?uc=visiteur&action=add" class="btn btn-success">+ Nouvelle fiche</a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Montant validé</th>
                    <th>État</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($lesFiches as $fiche) {
                    $annees = substr($fiche['anneeMois'], 0, 4);
                    $mois = substr($fiche['anneeMois'], 4, 2);
                    $moisAffichage = $mois . '/' . $annees;
                    
                    // Détermination de la couleur du badge
                    $badgeClass = 'btn-warning'; 
                    if ($fiche['idEtat'] === 'VA' || $fiche['idEtat'] === 'RB') {
                        $badgeClass = 'btn-success';
                    } elseif ($fiche['idEtat'] === 'NV') {
                        $badgeClass = 'btn-danger';
                    }
                ?>
                <tr>
                    <td><?= htmlspecialchars($moisAffichage) ?></td>
                    <td>
                        <?php 
                        // LOGIQUE CORRIGÉE : Si le montant est présent (même 0.00), on l'affiche.
                        // On considère qu'une fiche validée (VA) ou remboursée (RB) doit afficher son montant.
                        if ($fiche['idEtat'] === 'VA' || $fiche['idEtat'] === 'RB' || !empty($fiche['montantValide'])) {
                            echo htmlspecialchars($fiche['montantValide'] ?? '0.00') . ' €';
                        } else {
                            echo '<i style="color: #999;">En attente</i>';
                        }
                        ?>
                    </td>
                    <td><span class="badge-etat <?= $badgeClass ?>"><?= htmlspecialchars($fiche['idEtat']) ?></span></td>
                    <td class="text-center">
                        <div class="d-flex justify-center" style="gap: 5px;">
                            <a href="index.php?uc=visiteur&action=suivis&id=<?= $fiche['idVisiteur'] ?>&anneeMois=<?= $fiche['anneeMois'] ?>" class="btn btn-primary">Suivi</a>
                            <?php if ($fiche['idEtat'] === 'CR' || $fiche['idEtat'] === 'NV'): ?>
                                <a href="index.php?uc=visiteur&action=edit&id=<?= $fiche['idVisiteur'] ?>&anneeMois=<?= $fiche['anneeMois'] ?>" class="btn btn-warning">Modifier</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>