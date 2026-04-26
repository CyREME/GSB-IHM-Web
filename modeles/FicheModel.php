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

    /**
     * Récupère les fiches d'un visiteur avec calcul dynamique du total
     */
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

    /**
     * Récupère une fiche précise
     */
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

    /**
     * ALIAS pour getLaFiche (Requis par c_comptable.php ligne 93)
     */
    public function getFiche($idVisiteur, $anneeMois) {
        return $this->getLaFiche($idVisiteur, $anneeMois);
    }

    /**
     * Récupère les mois des fiches d'un visiteur
     */
    public function getMoisFichesByVisiteur($idVisiteur) {
        $sql = "SELECT anneeMois FROM fichefrais 
                WHERE idVisiteur = :id 
                ORDER BY anneeMois DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idVisiteur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour l'état d'une fiche
     */
    public function majEtatFiche($idVisiteur, $anneeMois, $idEtat) {
        $sql = "UPDATE fichefrais SET idEtat = :idEtat, dateModif = NOW() 
                WHERE idVisiteur = :id AND anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idEtat' => $idEtat,
            ':id' => $idVisiteur,
            ':anneeMois' => $anneeMois
        ]);
    }

    /**
     * Supprime une fiche
     */
    public function deleteFiche($idVisiteur, $anneeMois) {
        $sql = "DELETE FROM fichefrais WHERE idVisiteur = :id AND anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $idVisiteur, ':anneeMois' => $anneeMois]);
    }

    /**
     * Crée une nouvelle fiche
     */
    public function createFiche($idVisiteur, $anneeMois) {
        $sqlFiche = "INSERT INTO fichefrais (idVisiteur, anneeMois, nbJustificatifs, idEtat, dateModif) 
                     VALUES (:id, :anneeMois, 0, 'CR', NOW())";
        $stmt = $this->pdo->prepare($sqlFiche);
        $stmt->execute([':id' => $idVisiteur, ':anneeMois' => $anneeMois]);

        $forfaits = ['ETP', 'KM', 'NUI', 'REP'];
        foreach ($forfaits as $f) {
            $sqlLigne = "INSERT INTO lignefraisforfait (idVisiteur, anneeMois, idForfait, quantite) 
                         VALUES (:id, :anneeMois, :idF, 0)";
            $stmtL = $this->pdo->prepare($sqlLigne);
            $stmtL->execute([':id' => $idVisiteur, ':anneeMois' => $anneeMois, ':idF' => $f]);
        }
    }

    /**
     * Récupère les lignes de forfait
     */
    public function getLesLignesForfait($idVisiteur, $anneeMois) {
        $sql = "SELECT * FROM lignefraisforfait WHERE idVisiteur = :id AND anneeMois = :anneeMois";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idVisiteur, ':anneeMois' => $anneeMois]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ALIAS pour getLesLignesForfait (Requis par c_comptable.php ligne 97)
     */
    public function getLignesForfait($idVisiteur, $anneeMois) {
        return $this->getLesLignesForfait($idVisiteur, $anneeMois);
    }

    /**
     * Met à jour les quantités
     */
    public function majLignesForfait($idVisiteur, $anneeMois, $lesFrais) {
        foreach ($lesFrais as $idForfait => $quantite) {
            $sql = "UPDATE lignefraisforfait SET quantite = :q 
                    WHERE idVisiteur = :id AND anneeMois = :am AND idForfait = :idF";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':q' => $quantite, ':id' => $idVisiteur, ':am' => $anneeMois, ':idF' => $idForfait]);
        }
    }

    /**
     * Récupère les fiches VALIDÉES avec calcul du montant
     */
    public function getFichesValidees() {
        $sql = "SELECT ff.idVisiteur, ff.anneeMois, v.nom, v.prenom,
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
     * Récupère les fiches REMBOURSÉES
     */
    public function getFichesRemboursees() {
        $sql = "SELECT ff.idVisiteur, ff.anneeMois, v.nom, v.prenom,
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
     * Clôture automatique des fiches des mois précédents
     */
    public function cloturerFichesMoisPrecedents() {
        $moisPrecedent = date('Ym', strtotime('-1 month'));
        $sql = "UPDATE fichefrais SET idEtat = 'CL', dateModif = NOW() 
                WHERE anneeMois <= :mois AND idEtat = 'CR'";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':mois' => $moisPrecedent]);
    }
}