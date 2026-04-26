<div class="card">
    <div class="d-flex justify-between align-center mb-3">
        <h2 style="margin: 0;">Fiches de frais de : <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></h2>
        <a href="index.php?uc=visiteur&action=add" class="btn btn-success">+ Nouvelle fiche</a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Montant validé</th>
                    <th>État</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // La vue utilise $lesFiches qui a été préparée par le contrôleur
                    foreach ($lesFiches as $fiche) {
                        $annees = substr($fiche['anneeMois'], 0, 4);
                        $mois = substr($fiche['anneeMois'], 4, 2);
                        $moisAffichage = $mois . '/' . $annees;
                        
                        // 1. COULEUR PAR DÉFAUT (Jaune pour 'CR' et 'CL')
                        $badgeClass = 'btn-warning';
                        
                        // 2. CHANGEMENT DE COULEUR SELON L'ÉTAT
                        if ($fiche['idEtat'] === 'VA' || $fiche['idEtat'] === 'RB') {
                            $badgeClass = 'btn-success'; // Vert si validée ou payée
                        } elseif ($fiche['idEtat'] === 'NV') {
                            $badgeClass = 'btn-danger'; // Rouge si Non Valide
                        }

                        echo '<tr>
                        <td>' . htmlspecialchars($moisAffichage) . '</td>
                        <td>' . ($fiche['montantValide'] ? htmlspecialchars($fiche['montantValide']) . ' €' : 'En attente') . '</td>
                        <td><span class="btn ' . $badgeClass . '" style="padding: 3px 8px; font-size: 0.8rem; border-radius: 12px; pointer-events: none;">' . htmlspecialchars($fiche['idEtat']) . '</span></td>
                        <td class="text-center d-flex align-center justify-between" style="gap: 5px;">
                            <a href="index.php?uc=visiteur&action=suivis&id=' . $fiche['idVisiteur'] . '&anneeMois=' . $fiche['anneeMois'] . '" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.9rem;">Suivi</a>';
                        
                        // On autorise la modification si la fiche est En Cours (CR) OU Non Valide (NV)
                        if ($fiche['idEtat'] === 'CR' || $fiche['idEtat'] === 'NV') {
                            echo '<a href="index.php?uc=visiteur&action=edit&id=' . $fiche['idVisiteur'] . '&anneeMois=' . $fiche['anneeMois'] . '" class="btn btn-warning" style="padding: 5px 10px; font-size: 0.9rem;">Modifier</a>
                                  <a href="index.php?uc=visiteur&action=delete&id=' . $fiche['idVisiteur'] . '&mois=' . $moisAffichage . '&token=' . $_SESSION['csrf_token'] . '" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9rem;" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette fiche ?\');">Supprimer</a>';
                        }
                        
                        echo '</td>
                        </tr>';
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>