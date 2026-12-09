<?php
class Post {
    private $conn;

    public ?int $id = null;
    public int $utente_id = 0;
    public string $username = '';
    public string $titolo = '';
    public string $categoria = '';
    public string $contenuto = '';
    public ?string $data_creazione = null;
    public int $num_commenti = 0;

    public function __construct($db, array $row = []) {
        $this->conn = $db;

        if (!empty($row)) {
            $this->id = isset($row['id']) ? (int)$row['id'] : null;
            $this->utente_id = isset($row['utente_id']) ? (int)$row['utente_id'] : 0;
            $this->username = $row['username'] ?? '';
            $this->titolo = $row['titolo'] ?? '';
            $this->categoria = $row['categoria'] ?? '';
            $this->contenuto = $row['contenuto'] ?? '';
            $this->data_creazione = $row['data_creazione'] ?? null;
            $this->num_commenti = isset($row['num_commenti']) ? (int)$row['num_commenti'] : 0;
        }
    }

    public function isAutore(?int $utente_id): bool {
        return $utente_id !== null && $utente_id > 0 && $this->utente_id === $utente_id;
    }

    public function readAll(): array {
        $query = "SELECT p.*, u.username,
                  (SELECT COUNT(*) FROM commenti c WHERE c.post_id = p.id) AS num_commenti
                  FROM post p
                  JOIN utenti u ON p.utente_id = u.id
                  ORDER BY p.data_creazione DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $posts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $posts[] = new self($this->conn, $row);
        }
        return $posts;
    }

    public function readOne(int $id): ?self {
        $query = "SELECT p.*, u.username
                  FROM post p
                  JOIN utenti u ON p.utente_id = u.id
                  WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new self($this->conn, $row) : null;
    }

    public function create(int $utente_id, string $titolo, string $categoria, string $contenuto): bool {
        $query = "INSERT INTO post (utente_id, titolo, categoria, contenuto)
                  VALUES (:utente_id, :titolo, :categoria, :contenuto)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
        $stmt->bindParam(":titolo", $titolo);
        $stmt->bindParam(":categoria", $categoria);
        $stmt->bindParam(":contenuto", $contenuto);
        return $stmt->execute();
    }

    public function update(int $id, int $utente_id, string $titolo, string $categoria, string $contenuto): bool {
        $query = "UPDATE post
                  SET titolo = :titolo, categoria = :categoria, contenuto = :contenuto
                  WHERE id = :id AND utente_id = :utente_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
        $stmt->bindParam(":titolo", $titolo);
        $stmt->bindParam(":categoria", $categoria);
        $stmt->bindParam(":contenuto", $contenuto);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }

    public function delete(int $id, int $utente_id): bool {
        $query = "DELETE FROM post WHERE id = :id AND utente_id = :utente_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }

    public function aggiungiCommento(int $post_id, int $utente_id, string $testo): bool {
        $query = "INSERT INTO commenti (post_id, utente_id, testo)
                  VALUES (:post_id, :utente_id, :testo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":post_id", $post_id, PDO::PARAM_INT);
        $stmt->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
        $stmt->bindParam(":testo", $testo);
        return $stmt->execute();
    }

    public function leggiCommenti(int $post_id) {
        $query = "SELECT c.*, u.username
                  FROM commenti c
                  JOIN utenti u ON c.utente_id = u.id
                  WHERE c.post_id = :post_id
                  ORDER BY c.data_creazione ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":post_id", $post_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}
?>