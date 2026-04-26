<div class="container-lg mt-3">
  
  <?php if (isset($messageSucces)): ?>
    <div style='background-color: var(--color-success); color: white; padding: 15px; border-radius: var(--border-radius-md); box-shadow: var(--box-shadow); text-align: center; margin-bottom: 20px;'>
      <strong>Succès :</strong> <?= htmlspecialchars($messageSucces) ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <div class="d-flex justify-between align-center mb-3" style="padding-bottom: 15px; border-bottom: 2px solid var(--color-background);">
      <h2 style="margin: 0; font-size: 1.5rem; color: var(--color-primary);">Gestion des utilisateurs</h2>
      <a href="index.php?uc=administrateur&action=add" class="btn btn-success" style="font-weight: 600; box-shadow: 0 2px 4px rgba(25, 135, 84, 0.3);">
        + Nouvel utilisateur
      </a>
    </div>
    
    <?php if (empty($visiteurs)): ?>
      <div class="text-center p-3" style="background-color: var(--color-background); border-radius: 8px; color: #666;">
        <p>Aucun utilisateur n'est actuellement enregistré dans le système.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Prénom</th>
              <th class="text-center">Date d'embauche</th>
              <th class="text-center" style="width: 250px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($visiteurs as $visiteur):
              $dateBrute = $visiteur['dateEmbauche'] ?? '';
              $datePropre = !empty($dateBrute) ? date('d/m/Y', strtotime($dateBrute)) : 'Non définie';
            ?>
            <tr>
              <td style="font-weight: 500;"><?= htmlspecialchars($visiteur['nom'] ?? '') ?></td>
              <td><?= htmlspecialchars($visiteur['prenom'] ?? '') ?></td>
              <td class="text-center"><?= $datePropre ?></td>
              <td>
                <div class="d-flex justify-center" style="gap: 10px;">
                  <a href="index.php?uc=administrateur&action=edit&id=<?= $visiteur['id'] ?>" class="btn btn-warning" style="padding: 6px 12px; font-size: 0.85rem; display: flex; align-items: center; gap: 5px;">
                    ✏️ Éditer
                  </a>
                  <a href="index.php?uc=administrateur&action=delete&id=<?= $visiteur['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.85rem; display: flex; align-items: center; gap: 5px;" onclick="return confirm('Cette action est irréversible.');">
                    🗑️ Supprimer
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <?php include 'vues/admin/v_btn_cloturer.php'; ?>

</div>