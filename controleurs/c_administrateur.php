<?php
// On sécurise : seul un admin peut accéder à ce contrôleur
if ($_SESSION['role'] !== 'A') {
    header('Location: index.php');
    exit();
}

// On charge les modèles nécessaires
require_once 'modeles/VisiteurModel.php';
require_once 'modeles/FicheModel.php';

$modeleVisiteur = new VisiteurModel();
$modeleFiche = new FicheModel();

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirListe';

switch ($action) {
    case 'add':
        // Initialisation des variables vides pour le formulaire (Nouvel utilisateur)
        $v_id = ''; $v_nom = ''; $v_prenom = ''; $v_adresse = '';
        $v_ville = ''; $v_cp = ''; $v_dateEmbauche = '';
        $v_idRole = 'V'; $v_login = ''; $v_mdp = '';
        
        include 'vues/admin/v_gestion_visiteur.php';
        break;

    case 'edit':
        // On récupère le visiteur à modifier via le Modèle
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
            $v_mdp = ''; // Par sécurité, on ne réaffiche pas le hash dans le champ
        }
        
        include 'vues/admin/v_gestion_visiteur.php';
        break;

    case 'editSend':
        // Sécurité CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur de sécurité CSRF.</h3></div>");
        }
        
        // Hachage du mot de passe
        $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
        
        // UPSERT via le modèle
        $modeleVisiteur->upsertVisiteur(
            $_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['adresse'],
            $_POST['ville'], $_POST['cp'], $_POST['dateEmbauche'],
            $_POST['idRole'], $_POST['login'], $mdp
        );
        
        header('Location: index.php?uc=administrateur&action=voirListe');
        exit();
        break;

    case 'delete':
        // Sécurité CSRF
        if (!isset($_REQUEST['token']) || $_REQUEST['token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur de sécurité CSRF.</h3></div>");
        }
        
        // Suppression via le modèle (les lignes et fiches seront supprimées automatiquement grâce au ON DELETE CASCADE de la BD)
        $modeleVisiteur->deleteVisiteur($_REQUEST['id']);
        
        header('Location: index.php?uc=administrateur&action=voirListe');
        exit();
        break;

    case 'cloturerFiche':
        // Sécurité CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("<div class='container mt-3'><h3 style='color:red;'>Erreur de sécurité CSRF.</h3></div>");
        }
        
        // Clôture via le Modèle
        $nbFichesCloturees = $modeleFiche->cloturerFichesRemboursees();
        $messageSucces = "$nbFichesCloturees fiche(s) remboursée(s) ont bien été clôturée(s) et archivée(s).";
        
        // On récupère les données pour réafficher la liste
        $visiteurs = $modeleVisiteur->getTousLesVisiteurs();
        $fichesRemboursees = $modeleFiche->getFichesRemboursees();
        include 'vues/admin/v_liste_visiteur.php';
        break;

    case 'voirListe':
    default:
        // On récupère TOUTES les données nécessaires pour le tableau de bord Admin
        $visiteurs = $modeleVisiteur->getTousLesVisiteurs();
        $fichesRemboursees = $modeleFiche->getFichesRemboursees();
        
        include 'vues/admin/v_liste_visiteur.php';
        break;
}
?>