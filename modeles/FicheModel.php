<?php
/**
 * Modèle FicheModel
 * Gère les fiches de frais et le calcul dynamique des montants.
 */
require_once 'includes/conn.php';

class FicheModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conn::getInstance();
    }

    public function getLaFiche($idVisiteur, $anneeMois) {
        $sql = "SELECT ff.*, e.libelle as etatLibelle,
                (SELECT SUM(lff.quantite * f.montant)
                 FROM lignefraisforfait lff
                 JOIN forfait f ON lff.idForfait = f.id
                 WHERE lff.idVisiteur = ff.idVisiteur AND lff.anneeMois = ff.anneeMois) as montantTotal
                FROM fichefrais ff
                JOIN etat e ON ff.idEtat = e.id
                WHERE ff.idVisiteur = :id AND ff.anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idVisiteur, ':anneeMois' => $anneeMois]);
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return !empty($res) ? $res[0] : null;
    }

    public function getFicheWithEtat($idVisiteur, $anneeMois) {
        return $this->getLaFiche($idVisiteur, $anneeMois);
    }

    public function getFiche($idVisiteur, $anneeMois) {
        return $this->getLaFiche($idVisiteur, $anneeMois);
    }

    public function getLesFiches($idVisiteur) {
        $sql = "SELECT ff.idVisiteur, ff.anneeMois, ff.idEtat, e.libelle as etatLibelle,
                (SELECT SUM(lff.quantite * f.montant) 
                 FROM lignefraisforfait lff 
                 JOIN forfait f ON lff.idForfait = f.id 
                 WHERE lff.idVisiteur = ff.idVisiteur AND lff.anneeMois = ff.anneeMois) as montantTotal
                FROM fichefrais ff
                JOIN etat e ON ff.idEtat = e.id
                WHERE ff.idVisiteur = :id 
                ORDER BY ff.anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idVisiteur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFichesByVisiteur($idVisiteur) {
        return $this->getLesFiches($idVisiteur);
    }

    public function getMoisFichesByVisiteur($idVisiteur) {
        $sql = "SELECT anneeMois FROM fichefrais WHERE idVisiteur = :id ORDER BY anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idVisiteur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLignesForfait($idVisiteur, $anneeMois) {
        $sql = "SELECT lff.*, f.libelle, f.montant FROM lignefraisforfait lff
                JOIN forfait f ON lff.idForfait = f.id
                WHERE lff.idVisiteur = :id AND lff.anneeMois = :am";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idVisiteur, ':am' => $anneeMois]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function upsertFiche($idV, $am, $nbJ, $etat = 'CR', $chemin = null) {
        $sql = "INSERT INTO fichefrais (idVisiteur, anneeMois, nbJustificatifs, idEtat, dateModif, cheminJustificatif) 
                VALUES (:idV, :am, :nbJ, :etat, NOW(), :chemin)
                ON DUPLICATE KEY UPDATE nbJustificatifs = :nbJ, idEtat = :etat, dateModif = NOW(),
                cheminJustificatif = :chemin"; 
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':idV' => $idV, ':am' => $am, ':nbJ' => $nbJ, ':etat' => $etat, ':chemin' => $chemin]);
    }

    public function updateJustificatifsFiche($idVisiteur, $anneeMois, $nbJustificatifs, $cheminJustificatif) {
        $sql = "UPDATE fichefrais SET nbJustificatifs = :nb, cheminJustificatif = :chemin, dateModif = NOW() 
                WHERE idVisiteur = :id AND anneeMois = :am";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nb' => $nbJustificatifs,
            ':chemin' => $cheminJustificatif,
            ':id' => $idVisiteur,
            ':am' => $anneeMois
        ]);
    }

    public function upsertLigneForfait($idV, $am, $idF, $qte) {
        $sql = "INSERT INTO lignefraisforfait (idVisiteur, anneeMois, idForfait, quantite)
                VALUES (:idV, :am, :idF, :qte) ON DUPLICATE KEY UPDATE quantite = :qte";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':idV' => $idV, ':am' => $am, ':idF' => $idF, ':qte' => $qte]);
    }

    public function cloturerFichesMoisPrecedents() {
        $moisPrecedent = date('Ym', strtotime('-1 month'));
        $sql = "UPDATE fichefrais SET idEtat = 'CL', dateModif = NOW() WHERE anneeMois <= :mois AND idEtat = 'CR'";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':mois' => $moisPrecedent]);
    }

    public function deleteFiche($idV, $am) {
        $sql = "DELETE FROM fichefrais WHERE idVisiteur = :idV AND anneeMois = :am";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':idV' => $idV, ':am' => $am]);
    }

    public function updateFicheEtatJustificatifs($idVisiteur, $anneeMois, $idEtat, $nbJustificatifs) {
        $sql = "UPDATE fichefrais SET idEtat = :idEtat, nbJustificatifs = :nb, dateModif = NOW() 
                WHERE idVisiteur = :id AND anneeMois = :am";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idEtat' => $idEtat,
            ':nb' => $nbJustificatifs,
            ':id' => $idVisiteur,
            ':am' => $anneeMois
        ]);
    }

    public function mettreEnPaiementFiches() {
        $sql = "UPDATE fichefrais SET idEtat = 'RB', dateModif = NOW() WHERE idEtat = 'VA'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->rowCount(); 
    }

    /**
     * CORRECTION : Ajout de la sous-requête de calcul du montantTotal
     */
    public function getFichesValidees() {
        $sql = "SELECT ff.*, v.nom, v.prenom,
                (SELECT SUM(lff.quantite * f.montant) 
                 FROM lignefraisforfait lff 
                 JOIN forfait f ON lff.idForfait = f.id 
                 WHERE lff.idVisiteur = ff.idVisiteur AND lff.anneeMois = ff.anneeMois) as montantTotal
                FROM fichefrais ff
                JOIN visiteur v ON ff.idVisiteur = v.id
                WHERE ff.idEtat = 'VA'
                ORDER BY ff.anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère la liste de toutes les fiches à l'état "Remboursée" (RB)
     * et calcule dynamiquement le montant total pour l'affichage.
     */
    public function getFichesRemboursees() {
        $sql = "SELECT ff.*, v.nom, v.prenom,
                (SELECT SUM(lff.quantite * f.montant) 
                 FROM lignefraisforfait lff 
                 JOIN forfait f ON lff.idForfait = f.id 
                 WHERE lff.idVisiteur = ff.idVisiteur AND lff.anneeMois = ff.anneeMois) as montantTotal
                FROM fichefrais ff
                JOIN visiteur v ON ff.idVisiteur = v.id
                WHERE ff.idEtat = 'RB'
                ORDER BY ff.anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Passe toutes les fiches "Remboursées" (RB) à l'état "Clôturé" (CL) pour l'archivage
     */
    public function cloturerFichesRemboursees() {
        $sql = "UPDATE fichefrais SET idEtat = 'CL', dateModif = NOW() WHERE idEtat = 'RB'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->rowCount(); // Retourne le nombre de fiches impactées
    }
}
?>