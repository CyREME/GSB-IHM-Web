<?php
// Démarre la temporisation de sortie pour éviter l'erreur "headers already sent"
ob_start(); 

// === INITIALISATION ET SÉCURITÉ ===
session_start([
  'cookie_httponly' => true,
  'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
  'cookie_samesite' => 'Strict'
]);

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'modeles/FicheModel.php';
$autoCloture = new FicheModel();
$autoCloture->cloturerFichesMoisPrecedents();

require_once 'includes/conn.php';

// === ROUTEUR ===
// On utilise 'uc' (Use Case / Cas d'utilisation) pour choisir le contrôleur
if (!isset($_SESSION['role'])) {
  $uc = 'connexion'; // Forcer la connexion si non connecté
} elseif (isset($_REQUEST['uc'])) {
  $uc = $_REQUEST['uc'];
} else {
  // Redirection par défaut selon le rôle
  switch ($_SESSION['role']) {
    case 'V': $uc = 'visiteur'; break;
    case 'C': $uc = 'comptable'; break;
    case 'A': $uc = 'administrateur'; break;
  }
}

// Affichage du Header (sauf cas spécifiques si besoin)
include 'vues/v_header.php';
echo '<main class="container mt-3">';

// Aiguillage vers les Contrôleurs
switch ($uc) {
  case 'connexion':
    include 'Controleurs/c_connexion.php';
    break;
  case 'visiteur':
    include 'controleurs/c_visiteur.php';
    break;
  case 'comptable':
    include 'controleurs/c_comptable.php';
    break;
  case 'administrateur':
    include 'controleurs/c_administrateur.php';
    break;

  case 'voirImage':
    include 'controleurs/c_image.php';
    break;
    
  case 'supprimerImageExistante':
    include 'controleurs/c_supprimer_image.php';
    break;
}

echo '</main>';
?>