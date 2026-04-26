<?php
/**
 * Vue : Saisie de fiche de frais (Visiteur)
 * Correction : Nettoyage radical des inputs pour éviter les envois fantômes
 */
?>
<div class="card-saas">
    <div class="card-saas-header">
        <h2 style="margin:0; font-size:1.2rem; font-weight: 800;">📝 Saisie de frais : <span style="color: var(--primary);"><?= htmlspecialchars($mois) ?>/<?= htmlspecialchars($annee) ?></span></h2>
        <div style="text-align: right; font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">JPG uniquement • Max 2Mo</div>
    </div>

    <form id="formFiche" action="index.php?uc=visiteur&action=addSend" method="post" enctype="multipart/form-data" style="display: contents;">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">
        <input type="hidden" name="annee" value="<?= htmlspecialchars($annee) ?>">

        <div class="card-saas-body">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; margin-bottom: 2.5rem; background: #f8fafc; padding: 2rem; border-radius: 12px; border: 1px solid var(--border-color);">
                <div class="form-group"><label>🍽️ Repas midi</label><input type="number" name="repas" value="<?= htmlspecialchars($repas) ?>" min="0" required></div>
                <div class="form-group"><label>🛏️ Nuitées</label><input type="number" name="nuitee" value="<?= htmlspecialchars($nuitee) ?>" min="0" required></div>
                <div class="form-group"><label>🚩 Étape</label><input type="number" name="etape" value="<?= htmlspecialchars($etape) ?>" min="0" required></div>
                <div class="form-group"><label>🚗 Kilomètres</label><input type="number" name="km" value="<?= htmlspecialchars($km) ?>" min="0" required></div>
            </div>

            <div style="display: grid; grid-template-columns: 350px 1fr; gap: 3rem;">
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="background: white; border: 3px solid var(--primary); padding: 2rem; border-radius: 16px; text-align: center;">
                        <label style="color: var(--primary); font-size: 0.9rem; font-weight: 800; margin-bottom: 1rem; display:block;">Nombre déclaré</label>
                        <input type="number" id="nbJustificatifs" name="nbJustificatifs" value="<?= htmlspecialchars($laFiche['nbJustificatifs'] ?? 0) ?>" min="0" required style="font-size: 3rem; text-align: center; border: none; color: var(--primary); font-weight: 900; background: transparent; width:100%;">
                    </div>
                    <button type="submit" class="btn-main"><span>💾 Enregistrer la fiche</span></button>
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label style="font-weight: 800; font-size: 0.85rem; text-transform: uppercase; color: var(--text-main); margin-bottom: 15px;">📸 Justificatifs numériques joints</label>
                    <div id="zone-miniatures-grid" style="background: #f1f5f9; border: 3px dashed var(--border-color); border-radius: 16px; padding: 1.5rem; min-height: 180px; display: flex; gap: 1.2rem; flex-wrap: wrap;">
                        
                        <?php if (isset($laFiche) && !empty($laFiche['cheminJustificatif'])): 
                            foreach (explode(',', $laFiche['cheminJustificatif']) as $img): 
                                $img = trim($img); if(empty($img)) continue; ?>
                            <div id="container_<?= md5($img) ?>" class="miniature-gsb">
                                <a href="index.php?uc=voirImage&nom=<?= $img ?>" target="_blank"><img src="index.php?uc=voirImage&nom=<?= $img ?>" style="border: 2px solid var(--primary);"></a>
                                <button type="button" class="btn-del" onclick="supprimerExistante('<?= $img ?>', '<?= md5($img) ?>', '<?= $annee.$mois ?>')">✕</button>
                            </div>
                        <?php endforeach; endif; ?>

                        <div id="liste_nouvelles_images" style="display: contents;"></div>

                        <div onclick="document.getElementById('input_gsb_selection').click()" style="width: 110px; height: 110px; display: flex; align-items: center; justify-content: center; background: white; border: 2.5px solid var(--border-color); border-radius: 12px; cursor: pointer; color: var(--primary); font-size: 3rem;">+
                            <input type="file" id="input_gsb_selection" accept="image/jpeg" multiple style="display: none;">
                        </div>
                    </div>
                    <div id="container_inputs_caches"></div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.miniature-gsb { width: 110px; height: 110px; position: relative; }
.miniature-gsb img { width: 100%; height: 100%; object-fit: cover; border-radius: 10px; transition: transform 0.2s; }
.miniature-gsb:hover img { transform: scale(1.05); }
.btn-del { position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; border: 2px solid white; border-radius: 50%; width: 26px; height: 26px; cursor: pointer; font-weight: 900; display: flex; align-items: center; justify-content: center; z-index: 5; }
</style>

<script>
    const inputSelection = document.getElementById('input_gsb_selection');
    const zoneNouvelles = document.getElementById('liste_nouvelles_images');
    let fichiersAEnvoyer = [];

    // Gestion de la sélection
    inputSelection.addEventListener('change', function() {
        Array.from(this.files).forEach(f => { if (f.type === "image/jpeg" && f.size <= 2*1024*1024) fichiersAEnvoyer.push(f); });
        this.value = ""; // Vider l'input physique immédiatement pour éviter les résidus
        rafraichirNouveaux();
    });

    function rafraichirNouveaux() {
        zoneNouvelles.innerHTML = "";
        fichiersAEnvoyer.forEach((f, idx) => {
            const url = URL.createObjectURL(f);
            const div = document.createElement('div');
            div.className = "miniature-gsb";
            div.innerHTML = `<a href="${url}" target="_blank"><img src="${url}" style="border: 2px solid #10b981;"></a>
                             <button type="button" class="btn-del" onclick="supprimerNouvelle(${idx})">✕</button>`;
            zoneNouvelles.appendChild(div);
        });
        majInputs();
    }

    function supprimerNouvelle(idx) { 
        fichiersAEnvoyer.splice(idx, 1); 
        rafraichirNouveaux(); 
    }

    function majInputs() {
        const container = document.getElementById('container_inputs_caches');
        container.innerHTML = ""; // VIDAGE SYSTÉMATIQUE POUR ÉVITER LES FANTÔMES
        
        if (fichiersAEnvoyer.length > 0) {
            const dt = new DataTransfer();
            fichiersAEnvoyer.forEach(f => dt.items.add(f));
            const inp = document.createElement('input');
            inp.type = "file"; inp.name = "justificatif[]"; 
            inp.files = dt.files; inp.style.display = "none"; inp.multiple = true;
            container.appendChild(inp);
        }
    }

    function supprimerExistante(nom, id, am) {
        if (confirm("Supprimer définitivement ?")) {
            fetch(`index.php?uc=supprimerImageExistante&nomImage=${nom}&anneeMois=${am}`)
                .then(r => r.json()).then(data => { if (data.success) document.getElementById('container_' + id).remove(); });
        }
    }

    document.getElementById('formFiche').addEventListener('submit', function(e) {
        const nbAttendu = parseInt(document.getElementById('nbJustificatifs').value);
        const nbReel = document.querySelectorAll('.miniature-gsb').length; // Comptage réel à l'écran
        
        if (nbReel !== nbAttendu) {
            e.preventDefault(); // Bloquer l'envoi
            const diff = Math.abs(nbAttendu - nbReel);
            const detail = (nbReel < nbAttendu) ? `Il manque <strong>${diff}</strong> justificatif(s).` : `Vous avez joint <strong>${diff}</strong> justificatif(s) en trop.`;
            showGsbModal("Erreur de cohérence", `Déclaré : ${nbAttendu}<br>Joints : ${nbReel}<br><br>${detail}`, "danger");
        }
    });
</script>