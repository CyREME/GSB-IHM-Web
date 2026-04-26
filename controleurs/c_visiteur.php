<?php
// On charge le modèle qui gère la base de données
require_once 'modeles/FicheModel.php';
$modeleFiche = new FicheModel();

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirListe';

switch ($action) {
    case 'add':
        $idVisiteur = $_SESSION['id'];
        $mois = date('m');
        $annee = date('Y');
        $nbJust = 0;
        $repas = 0; $nuitee = 0; $etape = 0; $km = 0;
        $laFiche = null;
        
        include 'vues/visiteur/v_gestion_fiche.php';
        break;

    case 'edit':
        $idVisiteur = $_SESSION['id'];
        $anneeMois = isset($_GET['anneeMois']) ? $_GET['anneeMois'] : null;
        
        if (!$anneeMois) {
            header('Location: index.php?uc=visiteur&action=voirListe');
            exit();
        }

        $annee = substr($anneeMois, 0, 4);
        $mois = substr($anneeMois, 4, 2);
        
        $laFiche = $modeleFiche->getFiche($idVisiteur, $anneeMois);
        $lesFrais = $modeleFiche->getLignesForfait($idVisiteur, $anneeMois);
        
        $repas = 0; $nuitee = 0; $etape = 0; $km = 0;
        
        foreach ($lesFrais as $ligne) {
            switch ($ligne['idForfait']) {
                case 'REP': $repas = $ligne['quantite']; break;
                case 'NUI': $nuitee = $ligne['quantite']; break;
                case 'ETP': $etape = $ligne['quantite']; break;
                case 'KM':  $km = $ligne['quantite']; break;
            }
        }

        include 'vues/visiteur/v_gestion_fiche.php';
        break;

    case 'addSend':
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("Erreur CSRF.");
        }

        $idVisiteur = $_SESSION['id'];
        $anneeMois = $_POST['annee'] . $_POST['mois'];
        $nbJustDeclares = (int)$_POST['nbJustificatifs'];
        
        // 1. Gestion des nouveaux fichiers
        $nomsFichiers = [];
        if (!empty($_FILES['justificatif']['name'][0])) {
            foreach ($_FILES['justificatif']['tmp_name'] as $key => $tmpName) {
                $extension = strtolower(pathinfo($_FILES['justificatif']['name'][$key], PATHINFO_EXTENSION));
                if (in_array($extension, ['jpg', 'jpeg']) && $_FILES['justificatif']['size'][$key] <= 2 * 1024 * 1024) {
                    $nomSecurise = bin2hex(random_bytes(10)) . '.jpg';
                    if (move_uploaded_file($tmpName, 'uploads/' . $nomSecurise)) {
                        $nomsFichiers[] = $nomSecurise;
                    }
                }
            }
        }

        // 2. CORRECTION MAJEURE : Nettoyage strict des images existantes depuis la BDD
        $ficheActuelle = $modeleFiche->getFiche($idVisiteur, $anneeMois);
        $imagesExistantes = [];
        
        if (!empty($ficheActuelle['cheminJustificatif'])) {
            $rawImages = explode(',', $ficheActuelle['cheminJustificatif']);
            foreach ($rawImages as $img) {
                $imgClean = trim($img);
                if (!empty($imgClean)) { // On évite les chaînes vides "fantômes"
                    $imagesExistantes[] = $imgClean;
                }
            }
        }
        
        // Fusion des anciennes et nouvelles images
        $toutesLesImages = array_merge($imagesExistantes, $nomsFichiers);
        $nbImagesReelles = count($toutesLesImages);

        // 3. VÉRIFICATION DE COHÉRENCE STRICTE
        if ($nbImagesReelles !== $nbJustDeclares) {
            $message = ($nbImagesReelles < $nbJustDeclares) 
                    ? "insuffisant (attendu : $nbJustDeclares, reçu : $nbImagesReelles)" 
                    : "trop élevé (attendu : $nbJustDeclares, reçu : $nbImagesReelles)";
                    
            die("<div class='container mt-3'>
                    <div class='card' style='border-color: #ef4444; padding: 2rem; text-align: center; border-radius: 12px;'>
                        <h3 style='color: #ef4444; margin-bottom: 1rem;'>❌ Erreur de cohérence du Serveur</h3>
                        <p style='margin-bottom: 2rem;'>Le nombre de justificatifs joints est $message.</p>
                        <a href='javascript:history.back()' style='background: #0056b3; color: white; padding: 0.8rem 2rem; border-radius: 8px; text-decoration: none; font-weight: bold;'>Retourner au formulaire</a>
                    </div>
                </div>");
        }

        // 4. Enregistrement (si c'est vide, on passe NULL pour forcer le vidage en base)
        $listeChemins = !empty($toutesLesImages) ? implode(',', $toutesLesImages) : null;

        $modeleFiche->upsertFiche($idVisiteur, $anneeMois, $nbJustDeclares, 'CR', $listeChemins);
        
        // Enregistrement des frais forfaitisés
        $lesFrais = ['REP' => $_POST['repas'], 'NUI' => $_POST['nuitee'], 'ETP' => $_POST['etape'], 'KM'  => $_POST['km']];
        foreach ($lesFrais as $idForfait => $quantite) {
            $modeleFiche->upsertLigneForfait($idVisiteur, $anneeMois, $idForfait, $quantite);
        }

        header('Location: index.php?uc=visiteur&action=voirListe');
        exit();
        break;
        
    case 'suivis':
        $idVisiteur = $_REQUEST['id'];
        $anneeMois = $_REQUEST['anneeMois'];

        $laFiche = $modeleFiche->getFicheWithEtat($idVisiteur, $anneeMois);

        if (!$laFiche) {
            $erreur = "Fiche introuvable.";
            include 'vues/visiteur/v_suivis_fiche.php';
            break;
        }

        $lesLignes = $modeleFiche->getLignesForfait($idVisiteur, $anneeMois);

        $repas = 0; $nuitee = 0; $etape = 0; $km = 0;
        foreach ($lesLignes as $ligne) {
            switch ($ligne['idForfait']) {
                case 'REP': $repas = $ligne['quantite']; break;
                case 'NUI': $nuitee = $ligne['quantite']; break;
                case 'ETP': $etape = $ligne['quantite']; break;
                case 'KM':  $km = $ligne['quantite']; break;
            }
        }

        $moisAffichage = substr($anneeMois, 4, 2) . '/' . substr($anneeMois, 0, 4);

        include 'vues/visiteur/v_suivis_fiche.php';
        break;

    case 'delete':
        if (!isset($_REQUEST['token']) || $_REQUEST['token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur de sécurité CSRF.</h3></div>");
        }

        $idVisiteur = $_REQUEST['id'];
        $anneeMois = $_REQUEST['mois'];

        $mois = substr($anneeMois, 0, 2);
        $annee = substr($anneeMois, 3, 5);
        $anneeMoisFormate = $annee . $mois;

        $modeleFiche->deleteFiche($idVisiteur, $anneeMoisFormate);

        header('Location: index.php?uc=visiteur&action=voirListe');
        exit();
        break;
            
    case 'voirListe':
    default:
        $lesFiches = $modeleFiche->getFichesByVisiteur($_SESSION['id']);
        include 'vues/visiteur/v_liste_fiche.php';
        break;
}
?>