<?php
class Post {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    //Leggi tutti i post
    public function readAll() {
        $query = "SELECT p.*, u.username, 
                  (SELECT COUNT(*) FROM commenti c WHERE c.post_id = p.id) as num_commenti
                  FROM post p
                  JOIN utenti u ON p.utente_id = u.id
                  ORDER BY p.data_creazione DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    //Leggi singolo post 
    public function readOne($id) {
        $query = "SELECT p.*, u.username FROM post p JOIN utenti u ON p.utente_id = u.id WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Crea post
    public function create($utente_id, $titolo, $categoria, $contenuto, $immagine) {
        $query = "INSERT INTO post (utente_id, titolo, categoria, contenuto, immagine) 
                  VALUES (:utente_id, :titolo, :categoria, :contenuto, :immagine)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":utente_id", $utente_id);
        $stmt->bindParam(":titolo", $titolo);
        $stmt->bindParam(":categoria", $categoria);
        $stmt->bindParam(":contenuto", $contenuto);
        $stmt->bindParam(":immagine", $immagine);
        return $stmt->execute();
    }

    //Modifica post 
    public function update($id, $utente_id, $titolo, $categoria, $contenuto, $immagine) {
        $query = "UPDATE post SET titolo = :titolo, categoria = :categoria, contenuto = :contenuto, immagine = :immagine 
                  WHERE id = :id AND utente_id = :utente_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":utente_id", $utente_id);
        $stmt->bindParam(":titolo", $titolo);
        $stmt->bindParam(":categoria", $categoria);
        $stmt->bindParam(":contenuto", $contenuto);
        $stmt->bindParam(":immagine", $immagine);
        return $stmt->execute();
    }

    //Elimina post
    public function delete($id, $utente_id) {
        $query = "DELETE FROM post WHERE id = :id AND utente_id = :utente_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":utente_id", $utente_id);
        return $stmt->execute();
    }

    //Aggiungi commento
    public function aggiungiCommento($post_id, $utente_id, $testo) {
        $query = "INSERT INTO commenti (post_id, utente_id, testo) VALUES (:post_id, :utente_id, :testo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":post_id", $post_id);
        $stmt->bindParam(":utente_id", $utente_id);
        $stmt->bindParam(":testo", $testo);
        return $stmt->execute();
    }

    //Leggi commenti
    public function leggiCommenti($post_id) {
        $query = "SELECT c.*, u.username FROM commenti c 
                  JOIN utenti u ON c.utente_id = u.id 
                  WHERE c.post_id = :post_id ORDER BY c.data_creazione ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":post_id", $post_id);
        $stmt->execute();
        return $stmt;
    }
}
?>