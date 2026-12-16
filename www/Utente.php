<?php
class Utente {
    private $conn;
    private $table = "utenti";

    public function __construct($db) {
        $this->conn = $db;
    }

    //Registrazione con password_hash
    public function registra($username, $password) {
        $query = "INSERT INTO " . $this->table . " (username, password) VALUES (:username, :password)";
        $stmt = $this->conn->prepare($query);

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $hash);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            //Username esiste già
            return false; 
        }
    }

    //Login con password_verify
    public function login($username, $password) {
        $query = "SELECT id, username, password FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($password, $row['password'])) {
                //Login riuscito restituisce i dati utente
                return $row; 
            }
        }
        return false;
    }
}
?>