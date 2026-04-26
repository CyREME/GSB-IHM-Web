<div class="container-md mt-3">
  <div class="card">
    <h2 class="text-center mb-3"><?= !empty($v_id) ? 'Modifier le visiteur' : 'Créer un visiteur' ?></h2>
    
    <form action="index.php?uc=administrateur&action=editSend" method="post">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      
      <div class="form-grid">
        <div class="form-group">
          <label for="id">Identifiant :</label>
          <input type="text" id="id" name="id" value="<?= htmlspecialchars($v_id) ?>" <?= !empty($v_id) ? 'readonly' : 'required' ?>>
        </div>

        <div class="form-group">
          <label for="idRole">Rôle :</label>
          <select id="idRole" name="idRole">
            <option value="V" <?= ($v_idRole === 'V') ? 'selected' : ''?>>Visiteur</option>
            <option value="C" <?= ($v_idRole === 'C') ? 'selected' : ''?>>Comptable</option>
            <option value="A" <?= ($v_idRole === 'A') ? 'selected' : ''?>>Administrateur</option>
          </select>
        </div>

        <div class="form-group">
          <label for="nom">Nom :</label>
          <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($v_nom) ?>" required>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom :</label>
          <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($v_prenom) ?>" required>
        </div>

        <div class="form-group form-full-width">
          <label for="adresse">Adresse complète :</label>
          <input type="text" id="adresse" name="adresse" value="<?= htmlspecialchars($v_adresse) ?>">
        </div>

        <div class="form-group">
          <label for="cp">Code Postal :</label>
          <input type="text" id="cp" name="cp" value="<?= htmlspecialchars($v_cp) ?>">
        </div>

        <div class="form-group">
          <label for="ville">Ville :</label>
          <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($v_ville) ?>">
        </div>

        <div class="form-group">
          <label for="dateEmbauche">Date d'embauche :</label>
          <input type="date" id="dateEmbauche" name="dateEmbauche" value="<?= htmlspecialchars($v_dateEmbauche) ?>" required>
        </div>

        <div class="form-group">
          <label for="login">Login de connexion :</label>
          <input type="text" id="login" name="login" value="<?= htmlspecialchars($v_login) ?>" required>
        </div>

        <div class="form-group">
          <label for="mdp">Nouveau mot de passe :</label>
          <input type="password" id="mdp" name="mdp" placeholder="Saisir le mot de passe" required>
        </div>
      </div> 
      
      <div class="text-center mt-2">
        <button type="submit" class="btn btn-primary" style="width: 200px;">Enregistrer</button>
      </div>
    </form>
  </div>
</div>