<?php
/**
 * Vue : Espace de Connexion
 * Design : Centré, élargi, typographie affirmée pour réduire l'espace vide
 */
?>
<div style="display: flex; flex: 1; justify-content: center; align-items: center; width: 100%; height: 100%; min-height: calc(100vh - 150px);">
    <div class="card-saas" style="width: 100%; max-width: 500px; height: auto; padding: 3rem 2.5rem; border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);">
        
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <img src="assets/img/logo.png" alt="GSB Logo" style="height: 60px; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.8rem; font-weight: 900; color: var(--text-main); margin-bottom: 0.5rem; letter-spacing: -0.5px;">Bienvenue sur GSB</h2>
            <p style="color: var(--text-muted); font-size: 1rem;">Veuillez vous identifier pour accéder à votre espace</p>
        </div>
        
        <?php if (isset($connError)): ?>
            <div id="boite-erreur" style="background-color: #fef2f2; border: 2px solid var(--danger); color: var(--danger); padding: 1.2rem; border-radius: 12px; margin-bottom: 2rem; text-align: center; font-weight: 600; font-size: 0.95rem;">
                <?= htmlspecialchars($connError) ?>
                
                <div id="compte-a-rebours" style="font-size: 1.5rem; font-weight: 900; margin-top: 10px; letter-spacing: 2px;"></div>

                <?php if (isset($lockoutTime)): ?>
                <script>
                    const lockoutTime = <?= $lockoutTime ?> * 1000;
                    const spanCompteARebours = document.getElementById('compte-a-rebours');
                    const boiteErreur = document.getElementById('boite-erreur');
                    const btnSubmit = document.getElementById('btn-connexion');

                    // Désactiver le bouton pendant le blocage
                    if (btnSubmit) {
                        btnSubmit.disabled = true;
                        btnSubmit.style.opacity = "0.5";
                        btnSubmit.style.cursor = "not-allowed";
                    }

                    const minuteur = setInterval(function() {
                        const maintenant = new Date().getTime();
                        const distance = lockoutTime - maintenant;

                        if (distance <= 0) {
                            clearInterval(minuteur);
                            spanCompteARebours.innerHTML = "DÉBLOQUÉ";
                            boiteErreur.style.backgroundColor = "#ecfdf5";
                            boiteErreur.style.borderColor = "var(--success)";
                            boiteErreur.style.color = "var(--success)";
                            
                            if (btnSubmit) {
                                btnSubmit.disabled = false;
                                btnSubmit.style.opacity = "1";
                                btnSubmit.style.cursor = "pointer";
                            }
                            
                            setTimeout(function(){ window.location.href = 'index.php'; }, 1500);
                        } else {
                            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            const secondes = Math.floor((distance % (1000 * 60)) / 1000);
                            const affichageMin = minutes < 10 ? "0" + minutes : minutes;
                            const affichageSec = secondes < 10 ? "0" + secondes : secondes;
                            spanCompteARebours.innerHTML = affichageMin + ":" + affichageSec;
                        }
                    }, 1000);
                </script>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="index.php?uc=connexion&action=valideConnexion">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="login" style="font-size: 0.85rem; font-weight: 800; color: var(--text-main); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em;">Identifiant</label>
                <input type="text" id="login" name="login" value="<?= isset($_POST['login']) ? htmlspecialchars($_POST['login']) : '' ?>" required placeholder="ex: lvillechalane" style="background-color: #f8fafc; padding: 1.2rem 1rem; font-size: 1.1rem; border-width: 2px;">
            </div>
            
            <div class="form-group" style="margin-bottom: 2.5rem;">
                <label for="mdp" style="font-size: 0.85rem; font-weight: 800; color: var(--text-main); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em;">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required placeholder="••••••••" style="background-color: #f8fafc; padding: 1.2rem 1rem; font-size: 1.1rem; border-width: 2px;">
            </div>
            
            <button type="submit" id="btn-connexion" class="btn-main" style="width: 100%; padding: 1.2rem; font-size: 1.1rem; font-weight: 800; border-radius: 12px; box-shadow: 0 10px 20px -5px rgba(0, 86, 179, 0.4);">
                Se connecter à l'espace
            </button>
        </form>
        
    </div>
</div>