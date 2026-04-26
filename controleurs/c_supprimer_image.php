<?php
// Sécurité : Seul un utilisateur connecté peut supprimer
if (!isset($_SESSION['id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit();
}

require_once 'modeles/FicheModel.php';
$modeleFiche = new FicheModel();

// Récupération des paramètres
$idVisiteur = $_SESSION['id'];
$anneeMois = $_GET['anneeMois']; // ex: 202403
$nomImageASupprimer = basename($_GET['nomImage']); // Sécurité basename

// 1. Récupérer la liste actuelle des images de la fiche
$laFiche = $modeleFiche->getFiche($idVisiteur, $anneeMois);

if ($laFiche && !empty($laFiche['cheminJustificatif'])) {
    $images = explode(',', $laFiche['cheminJustificatif']);
    
    // 2. Chercher l'image dans la liste
    $key = array_search($nomImageASupprimer, $images);
    
    if ($key !== false) {
        // 3. Supprimer le fichier physiquement
        $cheminPhysique = 'uploads/' . $nomImageASupprimer;
        if (file_exists($cheminPhysique)) {
            unlink($cheminPhysique);
        }
        
        // 4. Mettre à jour la liste dans la base de données
        unset($images[$key]);
        $nouvelleListe = !empty($images) ? implode(',', $images) : null;
        $nouveauNb = count($images);
        
        $modeleFiche->updateJustificatifsFiche($idVisiteur, $anneeMois, $nouveauNb, $nouvelleListe);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit();
    }
}

header('Content-Type: application/json');
echo json_encode(['success' => false, 'error' => 'Image non trouvée']);
exit();