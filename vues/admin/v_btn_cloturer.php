<div class="card" style="background-color: var(--color-background); border: 1px dashed var(--color-border); text-align: center; margin-bottom: 20px;">
  <h3 style="color: #555; margin-bottom: 15px;">Archivage global</h3>
  <p style="color: #666; margin-bottom: 20px;">Permet de passer toutes les fiches actuellement "Remboursées" en état "Clôturé" afin de les archiver définitivement.</p>
  
  <form method="post" action="index.php?uc=administrateur&action=cloturerFiche">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <button type="submit" class="btn btn-primary" style="padding: 12px 25px; font-size: 1.1rem;" onclick="return confirm('Archiver toutes ces fiches ?');">
      📦 Clôturer les fiches remboursées
    </button>
  </form>
</div>

<div class="card">
  <h3 style="color: var(--color-primary); margin-bottom: 15px; font-size: 1.3rem;">📋 Fiches en attente de clôture</h3>
  
  <?php if (empty($fichesRemboursees)): ?>
    <div class="text-center p-3" style="background-color: var(--color-background); border-radius: 8px; color: #666;">
      <p>Aucune fiche à l'état "Remboursée" en attente de clôture.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Visiteur</th>
            <th class="text-center">Mois</th>
            <th class="text-center">Montant remboursé</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($fichesRemboursees as $fr): 
            $moisAffiche = substr($fr['anneeMois'], 4, 2) . '/' . substr($fr['anneeMois'], 0, 4);
            // Correction ici : on affiche 0.00 € si le montant est null
            $montant = ($fr['montantValide'] !== null) ? htmlspecialchars($fr['montantValide']) . ' €' : '0.00 €';
          ?>
          <tr>
            <td style="font-weight: 500;"><?= htmlspecialchars($fr['nom'] . ' ' . $fr['prenom']) ?></td>
            <td class="text-center"><?= $moisAffiche ?></td>
            <td class="text-center"><strong style="color: var(--color-primary);"><?= $montant ?></strong></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>