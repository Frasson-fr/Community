<?php
session_start();
//Se non sei loggato, vai al login
if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'Database.php';
require_once 'Post.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = (new Database())->getConnection();
    $post = new Post($db);
    $post->create($_SESSION['utente_id'], $_POST['titolo'], $_POST['categoria'], $_POST['contenuto'], $_POST['immagine']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Nuovo Post - r/ACMilan</title></head>
<body>
    <h2>Crea un post su r/ACMilan</h2>
    <form method="POST">
        <input type="text" name="titolo" placeholder="Titolo del post (es. Pagelle Milan-Inter)" required style="width:300px"><br><br>
        <select name="categoria">
            <option value="Partita">Partita</option>
            <option value="Calciomercato">Calciomercato</option>
            <option value="Discussione">Discussione</option>
            <option value="Meme">Meme</option>
        </select><br><br>
        <input type="text" name="immagine" placeholder="Link immagine (opzionale)" style="width:300px"><br><br>
        <textarea name="contenuto" rows="5" cols="40" placeholder="Scrivi qui il tuo post..." required></textarea><br><br>
        <button type="submit">Pubblica</button>
        <a href="index.php">Annulla</a>
    </form>
</body>
</html>