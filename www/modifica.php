<?php
session_start();
if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'Database.php';
require_once 'Post.php';

$utente_id = (int)$_SESSION['utente_id'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$db = (new Database())->getConnection();
$postDao = new Post($db);
$post = $postDao->readOne((int)$id);

if (!$post || !$post->isAutore($utente_id)) {
    http_response_code(403);
    exit("Non puoi modificare i post di altri utenti.");
}

$categorie = ['Partita', 'Calciomercato', 'Discussione'];
$titolo = $post->titolo;
$categoria = in_array($post->categoria, $categorie, true) ? $post->categoria : 'Discussione';
$contenuto = $post->contenuto;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titolo = trim($_POST['titolo'] ?? '');
    $categoria = $_POST['categoria'] ?? 'Discussione';
    $contenuto = trim($_POST['contenuto'] ?? '');

    if (!in_array($categoria, $categorie, true)) {
        $categoria = 'Discussione';
    }

    if ($postDao->update((int)$post->id, $utente_id, $titolo, $categoria, $contenuto)) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Modifica Post - ACMilan</title></head>
<body>
    <h2>Modifica post su ACMilan</h2>
    <form method="POST" action="modifica.php?id=<?= (int)$post->id ?>">
        <input type="hidden" name="id" value="<?= (int)$post->id ?>">
        <input type="text" name="titolo" value="<?= htmlspecialchars($titolo) ?>" required style="width:300px"><br><br>
        <select name="categoria">
            <?php foreach ($categorie as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>" <?= $categoria === $cat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <textarea name="contenuto" rows="5" cols="40" required><?= htmlspecialchars($contenuto) ?></textarea><br><br>
        <button type="submit">Salva modifiche</button>
        <a href="index.php">Annulla</a>
    </form>
</body>
</html>