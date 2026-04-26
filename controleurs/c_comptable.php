<?php
// Sécurité : Réservé au comptable
if ($_SESSION['role'] !== 'C') {
    header('Location: index.php');
    exit();
}

require_once 'modeles/VisiteurModel.php';
require_once 'modeles/FicheModel.php';

$modeleVisiteur = new VisiteurModel();
$modeleFiche = new FicheModel();

// === ZONE DE TEST : SIMULATION DE DATE ===
// Le comptable ne peut valider qu'entre le 10 et le 20, et payer après le 20.
// $jourActuel = (int)date('d');
$jourActuel = 25; // Modifiez cette valeur pour tester les différents comportements
// =========================================

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirTableauBord';

switch ($action) {
    
    case 'validerFraisSend':
        $idV = $_POST['idVisiteur'] ?? '';
        $mois = $_POST['anneeMois'] ?? '';

        if ($jourActuel < 10 || $jourActuel > 20) {
            header("Location: index.php?uc=comptable&action=voirTableauBord&err=hors_delai_val&lstVisiteur=$idV&lstMois=$mois");
            exit();
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            header("Location: index.php?uc=comptable&action=voirTableauBord&err=csrf");
            exit();
        }

        $situation = $_POST['situation'];
        $nbJust = $_POST['nbJustificatifs'];
        
        $lesFrais = [
            'REP' => $_POST['repas'], 'NUI' => $_POST['nuitee'],
            'ETP' => $_POST['etape'], 'KM'  => $_POST['km']
        ];

        // Mise à jour
        $modeleFiche->updateFicheEtatJustificatifs($idV, $mois, $situation, $nbJust);
        foreach ($lesFrais as $idF => $qte) {
            $modeleFiche->upsertLigneForfait($idV, $mois, $idF, $qte);
        }

        header("Location: index.php?uc=comptable&action=voirTableauBord&success=fiche_validee&lstVisiteur=$idV&lstMois=$mois");
        exit();
        break;

    case 'mettreEnPaiement':

        if ($jourActuel < 20) {
            header("Location: index.php?uc=comptable&action=voirTableauBord&err=hors_delai_paiement");
            exit();
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            header("Location: index.php?uc=comptable&action=voirTableauBord&err=csrf");
            exit();
        }

        $nbFiches = $modeleFiche->mettreEnPaiementFiches();
        header("Location: index.php?uc=comptable&action=voirTableauBord&success=paiement_ok&nb=$nbFiches");
        exit();
        break;

    case 'voirTableauBord':
    default:
        $lesVisiteurs = $modeleVisiteur->getVisiteursAvecFiches();
        $fichesValidees = $modeleFiche->getFichesValidees(); // Pour le tableau du bas
        
        $idVisiteurSel = isset($_REQUEST['lstVisiteur']) ? $_REQUEST['lstVisiteur'] : null;
        $moisSel = isset($_REQUEST['lstMois']) ? $_REQUEST['lstMois'] : null;
        
        $lesMois = [];
        $laFiche = null;
        $repas = 0; $nuitee = 0; $etape = 0; $km = 0; $nbJustificatifs = 0;

        if ($idVisiteurSel) {
            $lesMois = $modeleFiche->getMoisFichesByVisiteur($idVisiteurSel);
            if (!$moisSel && !empty($lesMois)) {
                $moisSel = $lesMois[0]['anneeMois']; 
            }
        }

        if ($idVisiteurSel && $moisSel) {
            $laFiche = $modeleFiche->getFiche($idVisiteurSel, $moisSel);
            
            if ($laFiche) {
                $nbJustificatifs = $laFiche['nbJustificatifs'];
                $lignesDb = $modeleFiche->getLignesForfait($idVisiteurSel, $moisSel);
                
                foreach ($lignesDb as $ligne) {
                    switch ($ligne['idForfait']) {
                        case 'REP': $repas = $ligne['quantite']; break;
                        case 'NUI': $nuitee = $ligne['quantite']; break;
                        case 'ETP': $etape = $ligne['quantite']; break;
                        case 'KM':  $km = $ligne['quantite']; break;
                    }
                }
            }
        }

        #$moisActuelDb = date('Ym'); // En production
        $moisActuelDb = 202605; // Simulation

        $peutValider = ($jourActuel >= 10 && $jourActuel <= 20 && $moisSel < $moisActuelDb);
        $peutMettreEnPaiement = ($jourActuel >= 20);

        include 'vues/comptable/v_tableau_bord.php';
        break;
}
?>