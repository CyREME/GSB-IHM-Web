<?php
// On corrige le chemin pour pointer vers ton dossier "models"
require_once 'modeles/VisiteurModel.php';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'demandeConnexion';
$modeleVisiteur = new VisiteurModel();

switch ($action) {
    case 'demandeConnexion':
        // On affiche simplement la vue de connexion
        include 'vues/v_connexion.php'; // Attention ici aussi, ton dossier est "vues" et non "Vues"
        break;

    case 'valideConnexion':
        // === ÉTAPE 7 : VÉRIFICATION DU BLOCAGE ANTI-BRUTEFORCE ===
        if (isset($_SESSION['lockout_time']) && time() < $_SESSION['lockout_time']) {
            $tempsRestant = ceil(($_SESSION['lockout_time'] - time()) / 60);
            $connError = "Trop de tentatives échouées. Par sécurité, veuillez patienter : ";
            $lockoutTime = $_SESSION['lockout_time'];
            include 'vues/v_connexion.php';
            exit();
        }

        // S'il était bloqué mais que le temps est écoulé
        if (isset($_SESSION['lockout_time']) && time() >= $_SESSION['lockout_time']) {
            unset($_SESSION['login_attempts']);
            unset($_SESSION['lockout_time']);
        }

        $login = trim($_POST['login']);
        $mdpSaisi = $_POST['mdp']; 

        // Le contrôleur interroge le Modèle
        $user = $modeleVisiteur->getVisiteurParLogin($login);
        
        // Vérification du mot de passe
        if ($user && password_verify($mdpSaisi, $user['mdp'])) {
            // === SUCCÈS ===
            unset($_SESSION['login_attempts']);
            $_SESSION['login'] = $login; 
            $_SESSION['id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['role'] = $user['idRole'];
            
            session_regenerate_id(true); 
            
            // Redirection vers le routeur principal (index.php) qui gérera l'affichage du bon tableau de bord
            header('Location: index.php');
            exit();
            
        } else {
            // === ÉCHEC ===
            $_SESSION['login_attempts'] = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] + 1 : 1;
            
            if ($_SESSION['login_attempts'] >= 3) {
                $_SESSION['lockout_time'] = time() + (5 * 60);
                $connError = "Trop de tentatives. Par sécurité, vous êtes bloqué(e) pour 5 minutes.";
                $lockoutTime = $_SESSION['lockout_time'];
            } else {
                $tentativesRestantes = 3 - $_SESSION['login_attempts'];
                $connError = "Login ou mot de passe incorrect. (Il vous reste $tentativesRestantes tentative(s)).";
            }
            
            // Le contrôleur choisit la vue à afficher et lui transmet les données (erreur)
            include 'vues/v_connexion.php';
        }
        break;

    case 'deconnexion':
        session_destroy();
        header('Location: index.php');
        exit();
        break;
}
?>