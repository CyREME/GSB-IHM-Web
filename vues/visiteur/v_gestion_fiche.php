<div class="container-md">
    <div class="card">
        <h2 class="text-center mb-3">Saisie d'une fiche de frais</h2>

        <form id="formFiche" action="index.php?uc=visiteur&action=addSend" method="post" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <h3 class="mt-2 mb-2" style="font-size: 1.2rem; color: #555;">Période d'engagement</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="mois">Mois (2 chiffres) :</label>
                    <input type="number" id="mois" name="mois" value="<?php echo htmlspecialchars($mois); ?>" required min="1" max="12">
                </div>
                <div class="form-group">
                    <label for="annee">Année (4 chiffres) :</label>
                    <input type="number" id="annee" name="annee" value="<?php echo htmlspecialchars($annee); ?>" required min="2020">
                </div>
            </div>

            <hr class="mb-3 mt-2" style="border: 0; border-top: 1px solid var(--color-border);">

            <h3 class="mb-2" style="font-size: 1.2rem; color: #555;">Frais au forfait</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="repas">Repas midi :</label>
                    <input type="number" id="repas" name="repas" value="<?php echo htmlspecialchars($repas); ?>" required min="0">
                </div>
                <div class="form-group">
                    <label for="nuitee">Nuitées :</label>
                    <input type="number" id="nuitee" name="nuitee" value="<?php echo htmlspecialchars($nuitee); ?>" required min="0">
                </div>
                <div class="form-group">
                    <label for="etape">Etape :</label>
                    <input type="number" id="etape" name="etape" value="<?php echo htmlspecialchars($etape); ?>" required min="0">
                </div>
                <div class="form-group">
                    <label for="km">Km :</label>
                    <input type="number" id="km" name="km" value="<?php echo htmlspecialchars($km); ?>" required min="0">
                </div>
                
                <div class="form-group form-full-width">
                    <label style="font-weight: bold; color: var(--color-primary); margin-bottom: 10px; display: block;">
                        📋 Justificatifs enregistrés et nouveaux (JPG uniquement, max 2Mo)
                    </label>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="nbJustificatifs" style="font-weight: bold;">Nombre de justificatifs papier déclarés :</label>
                        <input type="number" id="nbJustificatifs" name="nbJustificatifs" 
                            value="<?= htmlspecialchars($laFiche['nbJustificatifs'] ?? 0) ?>" 
                            min="0" required style="width: 100px;">
                    </div>
                    
                    <div class="zone-upload-justificatifs">
                        
                        <?php
                        $anneeMoisFiche = $annee . $mois;
                        if (isset($laFiche) && !empty($laFiche['cheminJustificatif'])): 
                            $imagesExistantes = explode(',', $laFiche['cheminJustificatif']);
                            foreach ($imagesExistantes as $img): 
                                $img = trim($img);
                                if(empty($img)) continue;
                        ?>
                            <div id="container_<?= md5($img) ?>" class="miniature-container">
                                <a href="index.php?uc=voirImage&nom=<?= htmlspecialchars($img) ?>" target="_blank" title="Cliquez pour agrandir">
                                    <img src="index.php?uc=voirImage&nom=<?= htmlspecialchars($img) ?>" alt="Justificatif">
                                </a>
                                
                                <button type="button" class="btn-suppr-miniature" 
                                        onclick="confirmerSuppressionExistante('<?= htmlspecialchars($img) ?>', '<?= md5($img) ?>', '<?= $anneeMoisFiche ?>')" 
                                        title="Supprimer définitivement">&times;</button>
                            </div>
                        <?php
                            endforeach;
                        endif;
                        ?>

                        <div id="liste_nouvelles_images" style="display: flex; gap: 15px; flex-wrap: wrap;"></div>

                        <div class="btn-ajouter-miniature" onclick="document.getElementById('input_justificatifs').click()">
                            <span>+</span>
                            <input type="file" id="input_justificatifs" accept="image/jpeg" multiple style="display: none;">
                        </div>
                    </div>

                    <div id="container_inputs_caches"></div>
                </div>
            </div>

            <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary" style="width: 250px;">💾 Soumettre la fiche</button>
            </div>
        </form>
    </div>
</div>


<script>
    const inputFichier = document.getElementById('input_justificatifs');
    const zoneNouvelles = document.getElementById('liste_nouvelles_images');
    let fichiersAEnvoyer = []; // Stocke uniquement les NOUVEAUX fichiers

    // --- GESTION DES NOUVELLES IMAGES (JS) ---
    inputFichier.addEventListener('change', function() {
        const nouveauxFichiers = Array.from(inputFichier.files);
        
        nouveauxFichiers.forEach(fichier => {
            // Vérification stricte du format (JPG) et du poids (2Mo)
            if (fichier.type === "image/jpeg" && fichier.size <= 2 * 1024 * 1024) {
                fichiersAEnvoyer.push(fichier);
                afficherMiniatureNouvelle(fichier, fichiersAEnvoyer.length - 1);
            } else {
                alert("Le fichier " + fichier.name + " est trop lourd (>2Mo) ou n'est pas un JPG.");
            }
        });
        majInputsCaches();
    });

    function afficherMiniatureNouvelle(fichier, index) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = "miniature-container nouvelle";
            div.style = "position: relative; width: 100px; height: 100px; flex-shrink: 0;";
            div.innerHTML = `
                <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 2px solid var(--color-border); box-shadow: var(--box-shadow-light);">
                <button type="button" class="btn-suppr-miniature" onclick="supprimerNouvelleImage(${index})" title="Enlever ce fichier de la liste">
                    &times;
                </button>
            `;
            zoneNouvelles.appendChild(div);
        };
        reader.readAsDataURL(fichier);
    }

    function supprimerNouvelleImage(index) {
        fichiersAEnvoyer.splice(index, 1);
        rafraichirInterfaceNouvelle();
    }

    function rafraichirInterfaceNouvelle() {
        zoneNouvelles.innerHTML = "";
        fichiersAEnvoyer.forEach((f, i) => afficherMiniatureNouvelle(f, i));
        majInputsCaches();
    }

    // Synchronisation avec le formulaire HTML
    function majInputsCaches() {
        const container = document.getElementById('container_inputs_caches');
        container.innerHTML = "";
        
        if (fichiersAEnvoyer.length > 0) {
            const dt = new DataTransfer();
            fichiersAEnvoyer.forEach(f => dt.items.add(f));
            
            const realInput = document.createElement('input');
            realInput.type = "file";
            realInput.name = "justificatif[]";
            realInput.files = dt.files;
            realInput.style.display = "none";
            realInput.multiple = true;
            container.appendChild(realInput);
        }
    }

    // --- GESTION DES IMAGES EXISTANTES (PHP + AJAX) ---
    function confirmerSuppressionExistante(nomImage, idHtml, anneeMois) {
        if (confirm("Voulez-vous vraiment supprimer définitivement ce justificatif du serveur ? Cette action est irréversible.")) {
            
            // Appel AJAX au contrôleur PHP
            fetch(`index.php?uc=supprimerImageExistante&nomImage=${nomImage}&anneeMois=${anneeMois}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Suppression visuelle de la miniature
                        const container = document.getElementById('container_' + idHtml);
                        if (container) {
                            container.style.transition = 'opacity 0.3s, transform 0.3s';
                            container.style.opacity = '0';
                            container.style.transform = 'scale(0)';
                            setTimeout(() => container.remove(), 300);
                        }
                    } else {
                        alert("Erreur lors de la suppression du fichier : " + data.error);
                    }
                })
                .catch(error => {
                    alert("Erreur réseau : Impossible de contacter le serveur.");
                    console.error('Error:', error);
                });
        }
    }


    // --- VALIDATION DE LA COHÉRENCE DU NOMBRE DE PIÈCES ---
    document.getElementById('formFiche').addEventListener('submit', function(e) {
        // 1. Récupérer le nombre déclaré par l'utilisateur
        const nbAttendu = parseInt(document.getElementById('nbJustificatifs').value);
        
        // 2. Compter le nombre réel de miniatures présentes
        const nbReel = document.querySelectorAll('.miniature-container').length;

        // 3. Comparaison stricte
        if (nbReel !== nbAttendu) {
            // On bloque l'envoi
            e.preventDefault();

            if (nbReel < nbAttendu) {
                alert("⚠️ Cohérence impossible : Vous avez déclaré " + nbAttendu + " justificatif(s) mais vous n'en avez joint que " + nbReel + ".\n\nVeuillez ajouter les images manquantes ou rectifier le nombre déclaré.");
            } else {
                alert("⚠️ Cohérence impossible : Vous avez joint " + nbReel + " image(s) alors que vous n'en avez déclaré que " + nbAttendu + ".\n\nVeuillez supprimer les images en trop ou rectifier le nombre déclaré.");
            }
        }
    });

</script>