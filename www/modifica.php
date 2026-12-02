<?php
session_start();
if (!isset($_SESSION['utente_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit;
}

require_once 'Database.php';
require_once 'Post.php';

$db = (new Database())->getConnection();
$postObj = new Post($db);
$dati = $postObj->readOne($_GET['id']);

//Verifica che il post esista e appartenga all'utente loggato
if (!$dati || $dati['utente_id'] != $_SESSION['utente_id']) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $postObj->update($_GET['id'], $_SESSION['utente_id'], $_POST['titolo'], $_POST['categoria'], $_POST['contenuto'], $_POST['immagine']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Modifica Post</title></head>
<body>
    <h2>Modifica il tuo Post</h2>
    <form method="POST">
        <input type="text" name="titolo" value="<?= htmlspecialchars($dati['titolo']) ?>" required style="width:300px"><br><br>
        <select name="categoria">
            <option value="Partita" <?= $dati['categoria']=='Partita'?'selected':'' ?>>Partita</option>
            <option value="Calciomercato" <?= $dati['categoria']=='Calciomercato'?'selected':'' ?>>Calciomercato</option>
            <option value="Discussione" <?= $dati['categoria']=='Discussione'?'selected':'' ?>>Discussione</option>
            <option value="Meme" <?= $dati['categoria']=='Meme'?'selected':'' ?>>Meme</option>
        </select><br><br>
        <input type="text" name="immagine" value="<?= htmlspecialchars($dati['immagine']) ?>" style="width:300px"><br><br>
        <textarea name="contenuto" rows="5" cols="40" required><?= htmlspecialchars($dati['contenuto']) ?></textarea><br><br>
        <button type="submit">Salva Modifiche</button>
        <a href="index.php">Annulla</a>
    </form>
</body>
</html>