<?php
session_start();
require_once 'database.php';
require_once 'Post.php';

$db = (new database())->getConnection();
$postObj = new Post($db);

$utente_id = isset($_SESSION['utente_id']) ? (int)$_SESSION['utente_id'] : null;

//Gestione commenti e voti solo per utenti autenticati
if ($utente_id !== null) {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nuovo_commento'])) {
        $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
        $testoCommento = trim($_POST['testo_commento'] ?? '');
        if ($postId && $testoCommento !== '') {
            $postObj->aggiungiCommento($postId, $utente_id, $testoCommento);
        }
        header("Location: index.php");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['azione_voto'])) {
        $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
        $voto = filter_input(INPUT_POST, 'voto', FILTER_VALIDATE_INT);
        if ($postId && ($voto === 1 || $voto === -1)) {
            $postObj->vota($postId, $utente_id, $voto);
        }
        header("Location: index.php");
        exit;
    }
}

$posts = $postObj->readAll($utente_id);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>ACMilan</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .voto-attivo {
            font-weight: bold;
            outline: 2px solid currentColor;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">🔴⚫ ACMilan</div>
    <div>
        <?php if ($utente_id !== null && isset($_SESSION['username'])): ?>
            <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="inserisci.php">+ Crea Post</a>
            <a href="logout.php" class="logout-link">Logout</a>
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
            <h3 class="post-title"><?= htmlspecialchars($p->titolo) ?></h3>
            <p><?= nl2br(htmlspecialchars($p->contenuto)) ?></p>

            <div class="actions">
                <span>👍 <?= (int)$p->like_count ?></span>
                <span>👎 <?= (int)$p->dislike_count ?></span>

                <?php if ($utente_id !== null): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="post_id" value="<?= (int)$p->id ?>">
                        <input type="hidden" name="voto" value="1">
                        <button type="submit" name="azione_voto" class="<?= $p->voto_utente === 1 ? 'voto-attivo' : '' ?>">
                            Pollice su
                        </button>
                    </form>

                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="post_id" value="<?= (int)$p->id ?>">
                        <input type="hidden" name="voto" value="-1">
                        <button type="submit" name="azione_voto" class="<?= $p->voto_utente === -1 ? 'voto-attivo' : '' ?>">
                            Pollice giù
                        </button>
                    </form>
                <?php endif; ?>

                <span><?= (int)$p->num_commenti ?> Commenti</span>
                <?php if ($p->isAutore($utente_id)): ?>
                    <a href="modifica.php?id=<?= (int)$p->id ?>" class="btn-edit">Modifica</a>
                    <a href="elimina.php?id=<?= (int)$p->id ?>" onclick="return confirm('Eliminare il post?')" class="btn-delete">Elimina</a>
                <?php endif; ?>
            </div>

            <div class="comments-box">
                <?php
                $commenti = $postObj->leggiCommenti((int)$p->id);
                while ($c = $commenti->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="comment-item">
                        <strong class="comment-author"><?= htmlspecialchars($c['username']) ?>:</strong>
                        <?= htmlspecialchars($c['testo']) ?>
                    </div>
                <?php endwhile; ?>

                <?php if ($utente_id !== null): ?>
                    <form method="POST" class="comment-form">
                        <input type="hidden" name="post_id" value="<?= (int)$p->id ?>">
                        <input type="text" name="testo_commento" class="comment-input" placeholder="Scrivi un commento..." required>
                        <button type="submit" name="nuovo_commento" class="comment-btn">Invia</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>