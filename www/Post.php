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
    public int $like_count = 0;
    public int $dislike_count = 0;
    public ?int $voto_utente = null;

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
            $this->like_count = isset($row['like_count']) ? (int)$row['like_count'] : 0;
            $this->dislike_count = isset($row['dislike_count']) ? (int)$row['dislike_count'] : 0;
            $this->voto_utente = isset($row['voto_utente']) ? (int)$row['voto_utente'] : null;
        }
    }

    public function isAutore(?int $utente_id): bool {
        return $utente_id !== null && $utente_id > 0 && $this->utente_id === $utente_id;
    }

    public function readAll(?int $utente_id = null): array {
        $query = "SELECT p.*, u.username,
                  (SELECT COUNT(*) FROM commenti c WHERE c.post_id = p.id) AS num_commenti,
                  (SELECT COUNT(*) FROM valutazioni v WHERE v.post_id = p.id AND v.voto = 1) AS like_count,
                  (SELECT COUNT(*) FROM valutazioni v WHERE v.post_id = p.id AND v.voto = -1) AS dislike_count,
                  (SELECT v.voto FROM valutazioni v WHERE v.post_id = p.id AND v.utente_id = :utente_id LIMIT 1) AS voto_utente
                  FROM post p
                  JOIN utenti u ON p.utente_id = u.id
                  ORDER BY p.data_creazione DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(":utente_id", $utente_id, $utente_id !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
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

    public function vota(int $post_id, int $utente_id, int $voto): bool {
        if ($voto !== 1 && $voto !== -1) {
            return false;
        }

        $check = $this->conn->prepare(
            "SELECT voto FROM valutazioni WHERE post_id = :post_id AND utente_id = :utente_id"
        );
        $check->bindParam(":post_id", $post_id, PDO::PARAM_INT);
        $check->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
        $check->execute();
        $esistente = $check->fetch(PDO::FETCH_ASSOC);

        if ($esistente) {
            $votoAttuale = (int)$esistente['voto'];

            if ($votoAttuale === $voto) {
                $del = $this->conn->prepare(
                    "DELETE FROM valutazioni WHERE post_id = :post_id AND utente_id = :utente_id"
                );
                $del->bindParam(":post_id", $post_id, PDO::PARAM_INT);
                $del->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
                return $del->execute();
            }

            $upd = $this->conn->prepare(
                "UPDATE valutazioni SET voto = :voto WHERE post_id = :post_id AND utente_id = :utente_id"
            );
            $upd->bindParam(":voto", $voto, PDO::PARAM_INT);
            $upd->bindParam(":post_id", $post_id, PDO::PARAM_INT);
            $upd->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
            return $upd->execute();
        }

        $ins = $this->conn->prepare(
            "INSERT INTO valutazioni (post_id, utente_id, voto) VALUES (:post_id, :utente_id, :voto)"
        );
        $ins->bindParam(":post_id", $post_id, PDO::PARAM_INT);
        $ins->bindParam(":utente_id", $utente_id, PDO::PARAM_INT);
        $ins->bindParam(":voto", $voto, PDO::PARAM_INT);
        return $ins->execute();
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