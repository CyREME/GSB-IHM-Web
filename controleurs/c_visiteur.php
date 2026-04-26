<?php
// On charge le modèle qui gère la base de données
require_once 'modeles/FicheModel.php';
$modeleFiche = new FicheModel();

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirListe';

switch ($action) {
    case 'add':
        // 1. Logique d'initialisation pour une fiche vierge
        $idVisiteur = $_SESSION['id'];
        $mois = date('m');
        $annee = date('Y');
        $nbJust = 0;
        $repas = 0; $nuitee = 0; $etape = 0; $km = 0;
        
        // ON INITIALISE $laFiche A NULL POUR ÉVITER L'ERREUR DANS LA VUE
        $laFiche = null;
        
        include 'vues/visiteur/v_gestion_fiche.php';
        break;

    case 'edit':
        $idVisiteur = $_SESSION['id'];
        
        // Sécurité : on vérifie que anneeMois est bien présent dans l'URL
        $anneeMois = isset($_GET['anneeMois']) ? $_GET['anneeMois'] : null;
        
        if (!$anneeMois) {
            header('Location: index.php?uc=visiteur&action=voirListe');
            exit();
        }

        $annee = substr($anneeMois, 0, 4);
        $mois = substr($anneeMois, 4, 2);
        
        // On récupère la fiche pour avoir 'cheminJustificatif'
        $laFiche = $modeleFiche->getFiche($idVisiteur, $anneeMois);
        
        // Récupération des frais
        $lesFrais = $modeleFiche->getLignesForfait($idVisiteur, $anneeMois);
        
        // Sécurisation : on initialise à 0 si les lignes n'existent pas encore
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
        $nbJustDeclares = (int)$_POST['nbJustificatifs']; // Nouveau champ récupéré
        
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

        // 2. Récupérer les images déjà existantes pour faire le total
        $ficheActuelle = $modeleFiche->getFiche($idVisiteur, $anneeMois);
        $imagesExistantes = !empty($ficheActuelle['cheminJustificatif']) ? explode(',', $ficheActuelle['cheminJustificatif']) : [];
        
        // Fusion des anciennes et nouvelles images
        $toutesLesImages = array_merge($imagesExistantes, $nomsFichiers);
        $nbImagesReelles = count($toutesLesImages);

        $nbImagesReelles = count($toutesLesImages);

        // 3. VÉRIFICATION DE COHÉRENCE STRICTE
        if ($nbImagesReelles !== $nbJustDeclares) {
            $message = ($nbImagesReelles < $nbJustDeclares) 
                    ? "insuffisant (attendu : $nbJustDeclares, reçu : $nbImagesReelles)" 
                    : "trop élevé (attendu : $nbJustDeclares, reçu : $nbImagesReelles)";
                    
            die("<div class='container mt-3'>
                    <div class='card' style='border-color: var(--color-danger);'>
                        <h3 style='color: var(--color-danger);'>❌ Erreur de cohérence</h3>
                        <p>Le nombre de justificatifs joints est $message.</p>
                        <a href='javascript:history.back()' class='btn btn-primary'>Retourner au formulaire</a>
                    </div>
                </div>");
        }

        $listeChemins = !empty($toutesLesImages) ? implode(',', $toutesLesImages) : null;

        // 4. Enregistrement (on utilise le nombre déclaré par l'utilisateur comme demandé)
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
        // 1. Récupération des paramètres
        $idVisiteur = $_REQUEST['id'];
        $anneeMois = $_REQUEST['anneeMois'];

        // 2. Le Contrôleur interroge le Modèle
        $laFiche = $modeleFiche->getFicheWithEtat($idVisiteur, $anneeMois);

        // Sécurité si l'URL a été modifiée manuellement
        if (!$laFiche) {
            $erreur = "Fiche introuvable.";
            include 'vues/visiteur/v_suivis_fiche.php';
            break;
        }

        $lesLignes = $modeleFiche->getLignesForfait($idVisiteur, $anneeMois);

        // 3. Traitement de la logique métier
        $repas = 0; $nuitee = 0; $etape = 0; $km = 0;
        foreach ($lesLignes as $ligne) {
            switch ($ligne['idForfait']) {
                case 'REP': $repas = $ligne['quantite']; break;
                case 'NUI': $nuitee = $ligne['quantite']; break;
                case 'ETP': $etape = $ligne['quantite']; break;
                case 'KM':  $km = $ligne['quantite']; break;
            }
        }

        // Formatage pour l'affichage
        $moisAffichage = substr($anneeMois, 4, 2) . '/' . substr($anneeMois, 0, 4);

        // 4. Appel de la Vue
        include 'vues/visiteur/v_suivis_fiche.php';
        break;

    case 'delete':
        // 1. Le Contrôleur vérifie la sécurité
        if (!isset($_REQUEST['token']) || $_REQUEST['token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur de sécurité CSRF.</h3></div>");
        }

        $idVisiteur = $_REQUEST['id'];
        $anneeMois = $_REQUEST['mois'];

        // Formatage de la date (ex: 03/2026 -> 202603)
        $mois = substr($anneeMois, 0, 2);
        $annee = substr($anneeMois, 3, 5);
        $anneeMoisFormate = $annee . $mois;

        // 2. Le Contrôleur donne l'ordre au Modèle de supprimer la donnée en base
        $modeleFiche->deleteFiche($idVisiteur, $anneeMoisFormate);

        // 3. Le Contrôleur redirige l'utilisateur
        header('Location: index.php?uc=visiteur&action=voirListe');
        exit();
        break;
            
    case 'voirListe':
    default:
        // 1. Le Contrôleur demande les données au Modèle
        $lesFiches = $modeleFiche->getFichesByVisiteur($_SESSION['id']);
        
        // 2. Le Contrôleur appelle la Vue et lui transmet la variable $lesFiches
        include 'vues/visiteur/v_liste_fiche.php';
        break;
}
?>