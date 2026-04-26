<?php
/**
 * Vue : Bloc d'archivage des fiches remboursées
 */
?>
<div class="card-saas" style="border: 2px solid var(--primary); height: auto;">
    <div class="card-saas-header" style="background-color: rgba(0, 86, 179, 0.05);">
        <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: var(--primary);">📦 Archivage global des fiches remboursées</h2>
        
        <?php if (!empty($fichesRemboursees)): ?>
            <form method="post" action="index.php?uc=administrateur&action=cloturerFiche" id="formClotureGlobal" style="margin: 0;">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <button type="button" class="btn-main" style="padding: 0.8rem 2rem;" onclick="showGsbConfirm('📦 Archivage', 'Confirmez-vous l\'archivage de TOUTES ces fiches (Cette action est définitive) ?', () => document.getElementById('formClotureGlobal').submit());">
                    Archiver les fiches (<?= count($fichesRemboursees) ?>)
                </button>
            </form>
        <?php endif; ?>
    </div>
    
    <div class="card-saas-body">
        <?php if (empty($fichesRemboursees)): ?>
            <div style="text-align: center; color: var(--text-muted); font-style: italic; padding: 1rem;">Aucune fiche "Remboursée" en attente d'archivage.</div>
        <?php else: ?>
            <table style="margin: 0;">
                <thead>
                    <tr>
                        <th>Visiteur</th>
                        <th>Période</th>
                        <th>Montant remboursé</th>
                        <th>État actuel</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fichesRemboursees as $fr): 
                        $moisAffiche = substr($fr['anneeMois'], 4, 2) . '/' . substr($fr['anneeMois'], 0, 4);
                        $montant = isset($fr['montantTotal']) ? number_format($fr['montantTotal'], 2, ',', ' ') . ' €' : '0,00 €';
                    ?>
                    <tr>
                        <td style="font-weight: 700;"><?= htmlspecialchars($fr['nom'] . ' ' . $fr['prenom']) ?></td>
                        <td><?= $moisAffiche ?></td>
                        <td><strong style="color: var(--primary);"><?= $montant ?></strong></td>
                        <td><span class="badge-etat" style="background: rgba(0, 86, 179, 0.1); color: var(--primary);">Remboursée</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>