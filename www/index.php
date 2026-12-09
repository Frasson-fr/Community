<?php
session_start();
require_once 'Database.php';
require_once 'Post.php';

$db = (new Database())->getConnection();
$postObj = new Post($db);

$utente_id = isset($_SESSION['utente_id']) ? (int)$_SESSION['utente_id'] : null;

// Gestione eliminazione e commenti se loggati
if ($utente_id !== null) {
    if (isset($_GET['elimina'])) {
        $idElimina = filter_input(INPUT_GET, 'elimina', FILTER_VALIDATE_INT);
        if ($idElimina) {
            $postDaEliminare = $postObj->readOne($idElimina);
            if ($postDaEliminare && $postDaEliminare->isAutore($utente_id)) {
                $postObj->delete($idElimina, $utente_id);
            }
        }
        header("Location: index.php");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nuovo_commento'])) {
        $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
        $testoCommento = trim($_POST['testo_commento'] ?? '');
        if ($postId && $testoCommento !== '') {
            $postObj->aggiungiCommento($postId, $utente_id, $testoCommento);
        }
        header("Location: index.php");
        exit;
    }
}

$posts = $postObj->readAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>ACMilan</title>
    <style>
        body { background: #0e1113; color: #d7dedd; font-family: sans-serif; margin: 0; }
        .navbar { background: #1a1a1b; padding: 15px 30px; border-bottom: 1px solid #343536; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #ff4500; text-decoration: none; font-weight: bold; margin-left: 15px; }
        .container { max-width: 650px; margin: 20px auto; padding: 0 15px; }
        .card { background: #1a1a1b; border: 1px solid #343536; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .meta { font-size: 12px; color: #818384; margin-bottom: 8px; }
        .badge { background: #d32f2f; color: white; padding: 2px 6px; border-radius: 4px; font-size: 11px; }
        .actions { margin-top: 10px; font-size: 13px; }
        .actions a { color: #818384; margin-right: 15px; text-decoration: none; }
        .comments-box { background: #121213; padding: 10px; border-radius: 6px; margin-top: 10px; font-size: 13px; }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong style="color:#d32f2f; font-size:20px;">🔴⚫ ACMilan</strong></div>
    <div>
        <?php if ($utente_id !== null && isset($_SESSION['username'])): ?>
            <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="inserisci.php">+ Crea Post</a>
            <a href="logout.php" style="color:#818384;">Logout</a>
        <?php else: ?>
            <a href="login.php">Accedi</a>
            <a href="registra.php">Registrati</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php foreach ($posts as $p): ?>
        <div class="card">
            <div class="meta">
                <span class="badge"><?= htmlspecialchars($p->categoria) ?></span>
                Pubblicato da <strong><?= htmlspecialchars($p->username) ?></strong> • <?= htmlspecialchars($p->data_creazione ?? '') ?>
            </div>
            <h3 style="margin: 5px 0 10px 0;"><?= htmlspecialchars($p->titolo) ?></h3>
            <p><?= nl2br(htmlspecialchars($p->contenuto)) ?></p>

            <div class="actions">
                <span>💬 <?= (int)$p->num_commenti ?> Commenti</span>
                <?php if ($p->isAutore($utente_id)): ?>
                    <a href="modifica.php?id=<?= (int)$p->id ?>" style="color:#4da3ff;">✏️ Modifica</a>
                    <a href="?elimina=<?= (int)$p->id ?>" onclick="return confirm('Eliminare il post?')" style="color:#ff4d4d;">🗑️ Elimina</a>
                <?php endif; ?>
            </div>

            <div class="comments-box">
                <?php
                $commenti = $postObj->leggiCommenti((int)$p->id);
                while ($c = $commenti->fetch(PDO::FETCH_ASSOC)): ?>
                    <div style="margin-bottom: 6px; border-bottom: 1px solid #222; padding-bottom: 4px;">
                        <strong style="color:#aaa;"><?= htmlspecialchars($c['username']) ?>:</strong>
                        <?= htmlspecialchars($c['testo']) ?>
                    </div>
                <?php endwhile; ?>

                <?php if ($utente_id !== null): ?>
                    <form method="POST" style="margin-top:8px; display:flex; gap:5px;">
                        <input type="hidden" name="post_id" value="<?= (int)$p->id ?>">
                        <input type="text" name="testo_commento" placeholder="Scrivi un commento..." required style="flex:1; background:#1a1a1b; border:1px solid #343536; color:white; padding:5px;">
                        <button type="submit" name="nuovo_commento" style="background:#d32f2f; color:white; border:none; padding:5px 10px; cursor:pointer;">Invia</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
