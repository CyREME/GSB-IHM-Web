<div class="container mt-3" style="max-width: 500px;">
  <div class="card">
    <h2 class="text-center mb-3">Espace de Connexion</h2>
    
    <?php if (isset($connError)): ?>
      <div id="boite-erreur" style="background-color: var(--color-danger); color: white; padding: 10px; border-radius: var(--border-radius-sm); margin-bottom: 15px; text-align: center; font-weight: 500;">
        <?php echo htmlspecialchars($connError); ?>
        <span id="compte-a-rebours"></span>

        <?php if (isset($lockoutTime)): ?>
        <script>
          const lockoutTime = <?php echo $lockoutTime; ?> * 1000;
          const spanCompteARebours = document.getElementById('compte-a-rebours');
          const boiteErreur = document.getElementById('boite-erreur');

          const minuteur = setInterval(function() {
            const maintenant = new Date().getTime();
            const distance = lockoutTime - maintenant;

            if (distance <= 0) {
              clearInterval(minuteur);
              spanCompteARebours.innerHTML = "Temps écoulé, vous pouvez réessayer !";
              boiteErreur.style.backgroundColor = "var(--color-success)";
              setTimeout(function(){ window.location.href = 'index.php'; }, 2000);
            } else {
              const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
              const secondes = Math.floor((distance % (1000 * 60)) / 1000);
              const affichageMin = minutes < 10 ? "0" + minutes : minutes;
              const affichageSec = secondes < 10 ? "0" + secondes : secondes;
              spanCompteARebours.innerHTML = affichageMin + "m " + affichageSec + "s";
            }
          }, 1000);
        </script>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    
    <form method="post" action="index.php?uc=connexion&action=valideConnexion">
      <div class="form-group">
        <label for="login">Identifiant :</label>
        <input type="text" id="login" name="login" value="<?= isset($_POST['login']) ? htmlspecialchars($_POST['login']) : '' ?>" required>
      </div>
      
      <div class="form-group mb-3">
        <label for="mdp">Mot de passe :</label>
        <input type="password" id="mdp" name="mdp" required>
      </div>
      
      <div class="text-center">
        <button type="submit" class="btn btn-primary" style="width: 100%;">Connexion</button>
      </div>
    </form>
  </div>
</div>