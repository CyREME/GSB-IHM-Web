<?php
if ($_SESSION['role'] !== 'C') {
    header('Location: index.php');
    exit();
}

require_once 'modeles/VisiteurModel.php';
require_once 'modeles/FicheModel.php';

$modeleVisiteur = new VisiteurModel();
$modeleFiche = new FicheModel();

// === ZONE DE TEST : SIMULATION DE DATE ===
// Commentez la ligne réelle et décommentez la simulation pour vos tests
// $jourActuel = (int)date('d');
$jourActuel = 25;
// =========================================

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirTableauBord';

switch ($action) {
    
    case 'validerFraisSend':
        
        if ($jourActuel < 10 || $jourActuel > 20) {
            die("<div class='container mt-3'><h3 style='color:red;'>Hors délai : La validation n'est possible qu'entre le 10 et le 20 du mois.</h3></div>");
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur CSRF.</h3></div>");
        }

        $idV = $_POST['idVisiteur'];
        $mois = $_POST['anneeMois'];
        $situation = $_POST['situation'];
        $nbJust = $_POST['nbJustificatifs'];
        
        $lesFrais = [
            'REP' => $_POST['repas'], 'NUI' => $_POST['nuitee'],
            'ETP' => $_POST['etape'], 'KM'  => $_POST['km']
        ];

        // 1. Mise à jour de la fiche globale via le modèle
        $modeleFiche->updateFicheEtatJustificatifs($idV, $mois, $situation, $nbJust);

        // 2. Mise à jour des montants forfaitisés
        foreach ($lesFrais as $idF => $qte) {
            $modeleFiche->upsertLigneForfait($idV, $mois, $idF, $qte);
        }

        // On redirige avec un paramètre de succès et on garde la sélection en mémoire
        header("Location: index.php?uc=comptable&action=voirTableauBord&success=fiche&lstVisiteur=$idV&lstMois=$mois");
        exit();
        break;

    case 'mettreEnPaiement':

        if ($jourActuel < 20) {
            die("<div class='container mt-3'><h3 style='color:red;'>Hors délai : La mise en paiement n'est possible qu'à partir du 20 du mois.</h3></div>");
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur CSRF.</h3></div>");
        }

        $nbFiches = $modeleFiche->mettreEnPaiementFiches();
        header("Location: index.php?uc=comptable&action=voirTableauBord&success=paiement&nb=$nbFiches");
        exit();
        break;

    case 'voirTableauBord':
    default:
        // --- PRÉPARATION DES DONNÉES POUR LA VUE ---
        $lesVisiteurs = $modeleVisiteur->getVisiteursAvecFiches();
        $fichesValidees = $modeleFiche->getFichesValidees();
        
        // Maintien des sélections du formulaire
        $idVisiteurSel = isset($_REQUEST['lstVisiteur']) ? $_REQUEST['lstVisiteur'] : null;
        $moisSel = isset($_REQUEST['lstMois']) ? $_REQUEST['lstMois'] : null;
        
        $lesMois = [];
        $laFiche = null;
        $repas = 0; $nuitee = 0; $etape = 0; $km = 0; $nbJustificatifs = 0;

        if ($idVisiteurSel) {
            $lesMois = $modeleFiche->getMoisFichesByVisiteur($idVisiteurSel);
            if (!$moisSel && !empty($lesMois)) {
                $moisSel = $lesMois[0]['anneeMois']; // Sélectionne le mois le plus récent par défaut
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

        // --- CALCUL DES DROITS TEMPORELS ---

        #$moisActuelDb = date('Ym'); // ex: 202604
        $moisActuelDb = 202605; // Simulation pour tests

        // Autorisation de validation :
        // 1. On est entre le 10 et le 20
        // 2. La fiche sélectionnée est d'un mois strictement inférieur au mois actuel
        $peutValider = ($jourActuel >= 10 && $jourActuel <= 20 && $moisSel < $moisActuelDb);

        // Autorisation de mise en paiement :
        // 1. On est le 20 ou plus
        // (Le filtrage des fiches VA se fera par le mois dans la requête SQL)
        $peutMettreEnPaiement = ($jourActuel >= 20);

        // --- APPEL DE LA VUE ---
        include 'vues/comptable/v_tableau_bord.php';
        break;
}
?>