<?php
// Sécurité : Seul un admin peut y accéder
if ($_SESSION['role'] !== 'A') {
    header('Location: index.php');
    exit();
}

require_once 'modeles/VisiteurModel.php';
require_once 'modeles/FicheModel.php';

$modeleVisiteur = new VisiteurModel();
$modeleFiche = new FicheModel();

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirListe';

switch ($action) {
    case 'add':
        $v_id = ''; $v_nom = ''; $v_prenom = ''; $v_adresse = '';
        $v_ville = ''; $v_cp = ''; $v_dateEmbauche = '';
        $v_idRole = 'V'; $v_login = ''; $v_mdp = '';
        
        include 'vues/admin/v_gestion_visiteur.php';
        break;

    case 'edit':
        $idRecherche = $_REQUEST['id'];
        $leVisiteur = $modeleVisiteur->getVisiteurById($idRecherche);

        if ($leVisiteur) {
            $v_id = $leVisiteur['id'];
            $v_nom = $leVisiteur['nom'];
            $v_prenom = $leVisiteur['prenom'];
            $v_adresse = $leVisiteur['adresse'];
            $v_ville = $leVisiteur['ville'];
            $v_cp = $leVisiteur['cp'];
            $v_dateEmbauche = $leVisiteur['dateEmbauche'];
            $v_idRole = $leVisiteur['idRole'] ?? 'V';
            $v_login = $leVisiteur['login'];
            $v_mdp = ''; 
        }
        
        include 'vues/admin/v_gestion_visiteur.php';
        break;

    case 'editSend':
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            header("Location: index.php?uc=administrateur&action=voirListe&err=csrf");
            exit();
        }
        
        $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
        
        $modeleVisiteur->upsertVisiteur(
            $_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['adresse'],
            $_POST['ville'], $_POST['cp'], $_POST['dateEmbauche'],
            $_POST['idRole'], $_POST['login'], $mdp
        );
        
        header('Location: index.php?uc=administrateur&action=voirListe&success=user_saved');
        exit();
        break;

    case 'delete':
        if (!isset($_REQUEST['token']) || $_REQUEST['token'] !== $_SESSION['csrf_token']) {
            header("Location: index.php?uc=administrateur&action=voirListe&err=csrf");
            exit();
        }
        
        $modeleVisiteur->deleteVisiteur($_REQUEST['id']);
        
        header('Location: index.php?uc=administrateur&action=voirListe&success=user_deleted');
        exit();
        break;

    case 'cloturerFiche':
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            header("Location: index.php?uc=administrateur&action=voirListe&err=csrf");
            exit();
        }
        
        $nbFichesCloturees = $modeleFiche->cloturerFichesRemboursees();
        
        header("Location: index.php?uc=administrateur&action=voirListe&success=fiches_cloturees&nb=$nbFichesCloturees");
        exit();
        break;

    case 'voirListe':
    default:
        $visiteurs = $modeleVisiteur->getTousLesVisiteurs();
        $fichesRemboursees = $modeleFiche->getFichesRemboursees();
        
        include 'vues/admin/v_liste_visiteur.php';
        break;
}
?>