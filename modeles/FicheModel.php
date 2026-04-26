<?php
require_once 'includes/conn.php';

class FicheModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conn::getInstance();
    }

    /**
     * Récupère toutes les fiches d'un visiteur spécifique
     */
    public function getFichesByVisiteur($idVisiteur) {
        $sql = "SELECT * FROM fichefrais WHERE idVisiteur = :idVisiteur ORDER BY anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idVisiteur' => $idVisiteur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Supprime une fiche de frais précise
     */
    public function deleteFiche($idVisiteur, $anneeMois) {
        $sql = "DELETE FROM fichefrais WHERE idVisiteur = :idVisiteur AND anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idVisiteur' => $idVisiteur,
            ':anneeMois' => $anneeMois
        ]);
    }

    /**
     * Récupère une fiche spécifique (pour la modification)
     */
    public function getFiche($idVisiteur, $anneeMois) {
        $sql = "SELECT * FROM fichefrais WHERE idVisiteur = :idVisiteur AND anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idVisiteur' => $idVisiteur, ':anneeMois' => $anneeMois]);
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return !empty($res) ? $res[0] : null;
    }

    /**
     * Récupère les lignes forfaitisées associées à une fiche
     */
    public function getLignesForfait($idVisiteur, $anneeMois) {
        $sql = "SELECT lff.*, f.libelle, f.montant
                FROM lignefraisforfait lff
                JOIN forfait f ON lff.idForfait = f.id
                WHERE lff.idVisiteur = :idVisiteur AND lff.anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idVisiteur' => $idVisiteur, ':anneeMois' => $anneeMois]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insère une nouvelle fiche ou met à jour si elle existe déjà (UPSERT)
     */
    public function upsertFiche($idVisiteur, $anneeMois, $nbJustificatifs, $forceEtat = 'CR', $chemin = null) {
        $sql = "INSERT INTO fichefrais (idVisiteur, anneeMois, nbJustificatifs, idEtat, dateModif, cheminJustificatif) 
                VALUES (:idVisiteur, :anneeMois, :nbJustificatifs, :forceEtat, NOW(), :chemin)
                ON DUPLICATE KEY UPDATE
                nbJustificatifs = :nbJustificatifs, 
                idEtat = :forceEtat, 
                dateModif = NOW(),
                cheminJustificatif = IFNULL(:chemin, cheminJustificatif)"; 
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idVisiteur' => $idVisiteur,
            ':anneeMois' => $anneeMois,
            ':nbJustificatifs' => $nbJustificatifs,
            ':forceEtat' => $forceEtat,
            ':chemin' => $chemin
        ]);
    }

    /**
     * Insère ou met à jour une ligne de frais au forfait
     */
    public function upsertLigneForfait($idVisiteur, $anneeMois, $idForfait, $quantite) {
        $sql = "INSERT INTO lignefraisforfait (idVisiteur, anneeMois, idForfait, quantite)
                VALUES (:idVisiteur, :anneeMois, :idForfait, :quantite)
                ON DUPLICATE KEY UPDATE
                quantite = :quantite";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idVisiteur' => $idVisiteur,
            ':anneeMois' => $anneeMois,
            ':idForfait' => $idForfait,
            ':quantite' => $quantite
        ]);
    }


    /**
     * Récupère une fiche spécifique avec le libellé de son état
     */
    public function getFicheWithEtat($idVisiteur, $anneeMois) {
        $sql = "SELECT ff.*, e.libelle as etatLibelle
                FROM fichefrais ff 
                JOIN etat e ON ff.idEtat = e.id
                WHERE ff.idVisiteur = :idVisiteur AND ff.anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idVisiteur' => $idVisiteur, ':anneeMois' => $anneeMois]);
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return !empty($res) ? $res[0] : null;
    }


    /**
     * Clôture toutes les fiches actuellement à l'état "Remboursée" (RB -> CL)
     * Retourne le nombre de fiches modifiées.
     */
    public function cloturerFichesRemboursees() {
        $sql = "UPDATE fichefrais SET idEtat = 'CL', dateModif = NOW() WHERE idEtat = 'RB'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * Récupère la liste des fiches remboursées (en attente d'archivage)
     */
    public function getFichesRemboursees() {
        $sql = "SELECT ff.idVisiteur, ff.anneeMois, ff.montantValide, v.nom, v.prenom 
                FROM fichefrais ff 
                JOIN visiteur v ON ff.idVisiteur = v.id 
                WHERE ff.idEtat = 'RB' 
                ORDER BY ff.anneeMois ASC, v.nom ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Récupère tous les mois disponibles pour un visiteur donné
     */
    public function getMoisFichesByVisiteur($idVisiteur) {
        $sql = "SELECT anneeMois FROM fichefrais WHERE idVisiteur = :idVisiteur ORDER BY anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idVisiteur' => $idVisiteur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour l'état et le nombre de justificatifs d'une fiche
     */
    public function updateFicheEtatJustificatifs($idVisiteur, $anneeMois, $idEtat, $nbJustificatifs) {
        $sql = "UPDATE fichefrais SET idEtat = :idEtat, nbJustificatifs = :nbJust, dateModif = NOW() 
                WHERE idVisiteur = :idVisiteur AND anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idEtat' => $idEtat, 
            ':nbJust' => $nbJustificatifs, 
            ':idVisiteur' => $idVisiteur, 
            ':anneeMois' => $anneeMois
        ]);
    }

    /**
 * Passe TOUTES les fiches "Validées" (VA) en "Remboursées" (RB)
 * Version Option B : Sans filtre de date pour les tests
 */
public function mettreEnPaiementFiches() {
    // 1. La requête simplifiée sans le marqueur :moisActuel
    $sql = "UPDATE fichefrais
            SET idEtat = 'RB', dateModif = NOW()
            WHERE idEtat = 'VA'";
            
    $stmt = $this->pdo->prepare($sql);
    
    // 2. L'exécution SANS tableau de paramètres car il n'y a plus de ":" dans le SQL
    $stmt->execute(); 
    
    return $stmt->rowCount();
}

    /**
     * Récupère toutes les fiches actuellement à l'état "Validée" (VA)
     */
    public function getFichesValidees() {
        $sql = "SELECT ff.idVisiteur, ff.anneeMois, ff.montantValide, v.nom, v.prenom 
                FROM fichefrais ff 
                JOIN visiteur v ON ff.idVisiteur = v.id 
                WHERE ff.idEtat = 'VA' 
                ORDER BY ff.anneeMois ASC, v.nom ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Clôture automatiquement les fiches "En cours" (CR) des mois précédents
     * Clôture uniquement les fiches "En cours" (CR) des mois précédents.
     * On laisse les fiches "Non Valides" (NV) accessibles pour correction.
     */
    public function cloturerFichesMoisPrecedents() {
        $moisActuel = date('Ym');
        
        // On ne cible que 'CR'. Si c'est 'NV', on laisse le visiteur modifier.
        $sql = "UPDATE fichefrais
                SET idEtat = 'CL', dateModif = NOW()
                WHERE idEtat = 'CR' AND anneeMois < :moisActuel";
                
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':moisActuel' => $moisActuel]);
    }

    /**
     * Met à jour uniquement la liste des justificatifs d'une fiche
     */
    public function updateJustificatifsFiche($idVisiteur, $anneeMois, $nbJust, $listeChemins) {
        $sql = "UPDATE fichefrais 
                SET nbJustificatifs = :nbJust, 
                    cheminJustificatif = :liste, 
                    dateModif = NOW() 
                WHERE idVisiteur = :idV AND anneeMois = :mois";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nbJust' => $nbJust,
            ':liste' => $listeChemins,
            ':idV' => $idVisiteur,
            ':mois' => $anneeMois
        ]);
    }

}
?>