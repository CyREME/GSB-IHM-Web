<?php

// On détermine l'action en cours pour savoir si on doit afficher le bouton retour

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'voirListe';

$actionsSansRetour = ['voirListe', 'connexion', 'voirTableauBord'];

?>



<link rel="stylesheet" href="assets/css/style.css">



<header>

    <div class="container header-content">

       

        <div class="header-left logo">

            <a href="index.php">

                <img src="assets/img/logo.png" alt="Logo GSB">

            </a>

        </div>



        <div class="header-center">

            <?php if (isset($_SESSION['role'])): ?>

                <span class="user-greeting" style="font-size: 1.1rem; font-weight: 600;">

                    <?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?>

                </span>

            <?php endif; ?>

        </div>



        <div class="header-right">

            <?php

            // 1. Le bouton retour (affiché selon les conditions)

            if (isset($_SESSION['role'])) {

                if (!in_array($action, $actionsSansRetour)) {

                    // Un vrai bouton retour universel en JavaScript, ou un lien vers l'accueil

                    echo '<a href="index.php" class="btn btn-warning" style="padding: 6px 15px;">&#8592; Retour</a>';

                }

            }

           

            // 2. Le bouton Déconnexion

            if (isset($_SESSION['role'])):

            ?>

                <a href="index.php?uc=connexion&action=deconnexion" class="btn btn-danger" style="padding: 6px 15px;">Déconnexion</a>

            <?php endif; ?>

        </div>



    </div>

</header>