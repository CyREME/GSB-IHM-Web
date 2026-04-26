<?php
require_once 'includes/conn.php';

class VisiteurModel {
private $pdo;

public function __construct() {
$this->pdo = Conn::getInstance();
}

  /**
  * Récupère un visiteur via son login (Rôle du Modèle : Lire les données)
  */
  public function getVisiteurParLogin($login) {
    $sql = "SELECT * FROM visiteur WHERE login = :login";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':login' => $login]);
    $user = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return !empty($user) ? $user[0] : null;
  }
  
  /**
  * Récupère tous les visiteurs classés par ordre alphabétique
  */
  public function getTousLesVisiteurs() {
    $sql = "SELECT * FROM visiteur ORDER BY nom ASC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /**
  * Récupère un visiteur précis par son ID (pour la modification)
  */
  public function getVisiteurById($id) {
    $sql = "SELECT * FROM visiteur WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return !empty($res) ? $res[0] : null;
  }

  /**
  * Supprime un visiteur
  */
  public function deleteVisiteur($id) {
    // Grâce au "ON DELETE CASCADE" de notre base de données,
    // supprimer le visiteur supprimera automatiquement ses fiches associées !
    $sql = "DELETE FROM visiteur WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([':id' => $id]);
  }

  /**
  * Insère ou met à jour un visiteur (UPSERT)
  */
  public function upsertVisiteur($id, $nom, $prenom, $adresse, $ville, $cp, $dateEmbauche, $idRole, $login, $mdp) {
    $sql = "INSERT INTO visiteur (id, nom, prenom, adresse, ville, cp, dateEmbauche, idRole, login, mdp) 
        VALUES (:id, :nom, :prenom, :adresse, :ville, :cp, :dateEmbauche, :idRole, :login, :mdp)
        ON DUPLICATE KEY UPDATE
        nom = :nom, prenom = :prenom, adresse = :adresse, ville = :ville,
        cp = :cp, dateEmbauche = :dateEmbauche, idRole = :idRole, login = :login, mdp = :mdp";
        
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([
      ':id' => $id, ':nom' => $nom, ':prenom' => $prenom, ':adresse' => $adresse,
      ':ville' => $ville, ':cp' => $cp, ':dateEmbauche' => $dateEmbauche,
      ':idRole' => $idRole, ':login' => $login, ':mdp' => $mdp
    ]);
  }

  
  /**
  * Récupère uniquement les visiteurs ayant au moins une fiche de frais
  */
  public function getVisiteursAvecFiches() {
    $sql = "SELECT DISTINCT v.id, v.nom, v.prenom 
        FROM visiteur v 
        JOIN fichefrais f ON v.id = f.idVisiteur 
        ORDER BY v.nom";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
?>