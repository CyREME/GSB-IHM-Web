<?php 
/**
 * Vue : Suivi détaillé d'une fiche (Visiteur)
 * Logique : Affichage du montant de remboursement validé par le comptable.
 */
if (isset($erreur)): 
?>
    <div class='container mt-3'>
        <div class='card text-center text-danger' style='font-weight: bold;'>
            <?= htmlspecialchars($erreur) ?>
        </div>
    </div>
<?php else: ?>
    <div class="container-lg mt-3">
        <div class="card">
            
            <div class="d-flex justify-between align-center mb-3">
                <h2 style="margin: 0;">Suivi de la fiche de frais</h2>
            </div>

            <div class="mb-3 p-3" style="background-color: var(--color-background); border-radius: var(--border-radius-sm); border: 1px solid var(--color-border); padding: 15px;">
                <div class="d-flex align-center" style="justify-content: center; gap: 50px;">
                    <div>
                        <strong style="color: var(--color-primary);">Période :</strong> <?= htmlspecialchars($moisAffichage) ?>
                    </div>
                    <div>
                        <strong style="color: var(--color-primary);">Situation :</strong> 
                        <span class="btn <?= ($laFiche['idEtat'] == 'VA' || $laFiche['idEtat'] == 'RB') ? 'btn-success' : 'btn-warning' ?>" style="padding: 3px 8px; font-size: 0.8rem; border-radius: 12px; pointer-events: none; margin-left: 5px;">
                            <?= htmlspecialchars($laFiche['etatLibelle']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <h3 class="mt-3 mb-2" style="font-size: 1.2rem; color: #555;">Détails des frais au forfait</h3>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th class="text-center">Repas midi</th>
                            <th class="text-center">Nuitée</th>
                            <th class="text-center">Etape</th>
                            <th class="text-center">Km</th>
                            <th class="text-center">Dernière modif.</th>
                            <th class="text-center">Remboursement</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center"><?= htmlspecialchars($repas) ?></td>
                            <td class="text-center"><?= htmlspecialchars($nuitee) ?></td>
                            <td class="text-center"><?= htmlspecialchars($etape) ?></td>
                            <td class="text-center"><?= htmlspecialchars($km) ?></td>
                            <td class="text-center"><?= htmlspecialchars(date('d/m/Y', strtotime($laFiche['dateModif']))) ?></td>
                            <td class="text-center">
                                <strong style="color: var(--color-primary); font-size: 1.1rem;">
                                    <?php 
                                    // LOGIQUE CORRIGÉE : On affiche le montant si la fiche est validée ou remboursée
                                    if ($laFiche['idEtat'] === 'VA' || $laFiche['idEtat'] === 'RB' || !empty($laFiche['montantValide'])) {
                                        echo htmlspecialchars($laFiche['montantValide'] ?? '0.00') . ' €';
                                    } else {
                                        echo '<i style="color: #999;">En attente</i>';
                                    }
                                    ?>
                                </strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($laFiche['cheminJustificatif'])): ?>
            <div class="mt-4" style="background: #f8f9fa; border-radius: 8px; border: 1px solid #ddd; padding: 25px;">
                <h4 style="color: var(--color-primary); margin-bottom: 20px;">
                    <i class="fas fa-paperclip"></i> Vos justificatifs joints :
                </h4>
                <div class="d-flex" style="gap: 20px; flex-wrap: wrap;">
                    <?php 
                    $images = explode(',', $laFiche['cheminJustificatif']);
                    foreach ($images as $img): 
                        if(empty(trim($img))) continue;
                    ?>
                        <div class="miniature-container" style="width: 120px; height: 120px;">
                            <a href="index.php?uc=voirImage&nom=<?= trim($img) ?>" target="_blank">
                                <img src="index.php?uc=voirImage&nom=<?= trim($img) ?>" 
                                    alt="Justificatif" 
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 2px solid var(--color-primary); transition: transform 0.2s;">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
<?php endif; ?>