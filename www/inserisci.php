<?php
session_start();
if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'Database.php';
require_once 'Post.php';

$categorie = ['Partita', 'Calciomercato', 'Discussione'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $categoria = $_POST['categoria'] ?? 'Discussione';
    if (!in_array($categoria, $categorie, true)) {
        $categoria = 'Discussione';
    }

    $db = (new Database())->getConnection();
    $post = new Post($db);
    $post->create(
        (int)$_SESSION['utente_id'],
        trim($_POST['titolo'] ?? ''),
        $categoria,
        trim($_POST['contenuto'] ?? '')
    );
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Nuovo Post - ACMilan</title></head>
<body>
    <h2>Crea un post su ACMilan</h2>
    <form method="POST">
        <input type="text" name="titolo" placeholder="Titolo del post (es. Pagelle Milan-Inter)" required style="width:300px"><br><br>
        <select name="categoria">
            <?php foreach ($categorie as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <textarea name="contenuto" rows="5" cols="40" placeholder="Scrivi qui il tuo post..." required></textarea><br><br>
        <button type="submit">Pubblica</button>
        <a href="index.php">Annulla</a>
    </form>
</body>
</html>