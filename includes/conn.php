<?php

/** Classe d'accès et de gestion de la base de données.

 * @package default

 * @author  Emeric Cellier

 * @version 1.0

*/



class Conn {

    private static $host = "localhost";
    private static $user = "root";
    private static $pass = ""; #password pour sur les pc du lycée
    private static $db = "projet_gsb_cellier";
    private static $port = "3307";
    private static $instance = null;
    private $pdo;



    /** * Constructeur privé pour le Singleton

     */

    private function __construct() {

        try {
            $this->pdo = new PDO(
                "mysql:host=" .self::$host . ";port=" . self::$port . ";dbname=" . self::$db . ";charset=utf8",
                self::$user,
                self::$pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] // Active les erreurs SQL
            );

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }

    }



    /** * Méthode pour obtenir l'instance unique de la classe
     */

    public static function getInstance() {

        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }



    /** * Exécute une requête SQL avec traitement différencié
     * @param string $sql La requête SQL
     * @return mixed Array si SELECT, bool sinon
     */

    public function execute($sql) {
        $stmt = $this->pdo->prepare($sql); // Utilisation de requêtes préparées pour la sécurité
        $result = $stmt->execute();

        if (str_starts_with(strtolower(trim($sql)), "select")) {
            // Si c'est un SELECT, on retourne toutes les lignes sous forme de tableau
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Sinon (INSERT, UPDATE, DELETE), on retourne le succès de l'opération
        return $result;

    }




    /**

     * Prépare une requête SQL sécurisée via PDO
     * @param string $sql La requête SQL avec des marqueurs
     * @return PDOStatement
     */

    public function prepare($sql) {
        return $this->pdo->prepare($sql);

    }



}



?>