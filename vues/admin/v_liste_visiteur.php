<?php
/**
 * Vue : Liste des utilisateurs et archivage
 * Design SaaS
 */
?>
<div style="display: flex; flex-direction: column; gap: 2.5rem;">

    <div class="card-saas" style="height: auto;">
        <div class="card-saas-header">
            <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800;">👥 Gestion des utilisateurs</h2>
            <a href="index.php?uc=administrateur&action=add" class="btn-main" style="background: var(--success); padding: 0.6rem 1.5rem;">+ Nouvel utilisateur</a>
        </div>
        
        <div class="card-saas-body">
            <?php if (empty($visiteurs)): ?>
                <div style="text-align: center; color: var(--text-muted); font-style: italic; padding: 2rem;">Aucun utilisateur enregistré.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Rôle</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Date d'embauche</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($visiteurs as $v):
                                $dateBrute = $v['dateEmbauche'] ?? '';
                                $datePropre = !empty($dateBrute) ? date('d/m/Y', strtotime($dateBrute)) : 'Non définie';
                                
                                $libelleRole = "Visiteur"; $colorRole = "#64748b";
                                if ($v['idRole'] === 'C') { $libelleRole = "Comptable"; $colorRole = "#0d9488"; }
                                if ($v['idRole'] === 'A') { $libelleRole = "Admin"; $colorRole = "#4f46e5"; }
                            ?>
                            <tr>
                                <td>
                                    <span class="badge-etat" style="background-color: <?= $colorRole ?>15; color: <?= $colorRole ?>;">
                                        <?= $libelleRole ?>
                                    </span>
                                </td>
                                <td style="font-weight: 700;"><?= htmlspecialchars($v['nom'] ?? '') ?></td>
                                <td><?= htmlspecialchars($v['prenom'] ?? '') ?></td>
                                <td><?= $datePropre ?></td>
                                <td style="text-align: right;">
                                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                        <a href="index.php?uc=administrateur&action=edit&id=<?= $v['id'] ?>" class="btn-main" style="padding: 5px 12px; font-size: 0.8rem; background: var(--warning);">Éditer</a>
                                        <button type="button" class="btn-main" style="padding: 5px 12px; font-size: 0.8rem; background: var(--danger);" onclick="showGsbConfirm('🗑️ Suppression', 'Confirmez-vous la suppression définitive de cet utilisateur ?', () => window.location.href='index.php?uc=administrateur&action=delete&id=<?= $v['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>')">Supprimer</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'vues/admin/v_btn_cloturer.php'; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_GET['err'])): ?>
        <?php if ($_GET['err'] === 'csrf'): ?>
            showGsbModal("❌ Erreur de sécurité", "Requête invalide.", "danger");
        <?php endif; ?>
        window.history.replaceState({}, document.title, "index.php?uc=administrateur&action=voirListe");

    <?php elseif (isset($_GET['success'])): ?>
        <?php if ($_GET['success'] === 'user_saved'): ?>
            showGsbModal("✅ Enregistrement réussi", "L'utilisateur a bien été sauvegardé dans la base de données.", "success");
        <?php elseif ($_GET['success'] === 'user_deleted'): ?>
            showGsbModal("🗑️ Suppression réussie", "L'utilisateur et toutes ses données associées ont été supprimés.", "success");
        <?php elseif ($_GET['success'] === 'fiches_cloturees'): ?>
            showGsbModal("📦 Archivage terminé", "<strong><?= (int)$_GET['nb'] ?></strong> fiche(s) ont été définitivement clôturées.", "success");
        <?php endif; ?>
        window.history.replaceState({}, document.title, "index.php?uc=administrateur&action=voirListe");
    <?php endif; ?>
});
</script>