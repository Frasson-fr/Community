<?php
session_start();
require_once 'Database.php';
require_once 'Post.php';

$db = (new Database())->getConnection();
$postObj = new Post($db);

// Gestione eliminazione e commenti se loggati
if (isset($_SESSION['utente_id'])) {
    if (isset($_GET['elimina'])) {
        $postObj->delete($_GET['elimina'], $_SESSION['utente_id']);
        header("Location: index.php"); exit;
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nuovo_commento'])) {
        $postObj->aggiungiCommento($_POST['post_id'], $_SESSION['utente_id'], $_POST['testo_commento']);
        header("Location: index.php"); exit;
    }
}

$posts = $postObj->readAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>r/ACMilan</title>
    <style>
        body { background: #0e1113; color: #d7dedd; font-family: sans-serif; margin: 0; }
        .navbar { background: #1a1a1b; padding: 15px 30px; border-bottom: 1px solid #343536; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #ff4500; text-decoration: none; font-weight: bold; margin-left: 15px; }
        .container { max-width: 650px; margin: 20px auto; padding: 0 15px; }
        .card { background: #1a1a1b; border: 1px solid #343536; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .meta { font-size: 12px; color: #818384; margin-bottom: 8px; }
        .badge { background: #d32f2f; color: white; padding: 2px 6px; border-radius: 4px; font-size: 11px; }
        .post-img { max-width: 100%; border-radius: 6px; margin: 10px 0; }
        .actions { margin-top: 10px; font-size: 13px; }
        .actions a { color: #818384; margin-right: 15px; text-decoration: none; }
        .comments-box { background: #121213; padding: 10px; border-radius: 6px; margin-top: 10px; font-size: 13px; }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong style="color:#d32f2f; font-size:20px;">🔴⚫ r/ACMilan</strong></div>
    <div>
        <?php if (isset($_SESSION['utente_id'])): ?>
            <span>u/<?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="inserisci.php">+ Crea Post</a>
            <a href="logout.php" style="color:#818384;">Logout</a>
        <?php else: ?>
            <a href="login.php">Accedi</a>
            <a href="registra.php">Registrati</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php while ($row = $posts->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="card">
            <div class="meta">
                <span class="badge"><?= htmlspecialchars($row['categoria']) ?></span>
                Pubblicato da <strong>u/<?= htmlspecialchars($row['username']) ?></strong> • <?= $row['data_creazione'] ?>
            </div>
            <h3 style="margin: 5px 0 10px 0;"><?= htmlspecialchars($row['titolo']) ?></h3>
            <p><?= nl2br(htmlspecialchars($row['contenuto'])) ?></p>
            
            <?php if (!empty($row['immagine'])): ?>
                <img src="<?= htmlspecialchars($row['immagine']) ?>" class="post-img">
            <?php endif; ?>

            <div class="actions">
                <span>💬 <?= $row['num_commenti'] ?> Commenti</span>
                <?php if (isset($_SESSION['utente_id']) && $_SESSION['utente_id'] == $row['utente_id']): ?>
                    <a href="modifica.php?id=<?= $row['id'] ?>" style="color:#4da3ff;">✏️ Modifica</a>
                    <a href="?elimina=<?= $row['id'] ?>" onclick="return confirm('Eliminare il post?')" style="color:#ff4d4d;">🗑️ Elimina</a>
                <?php endif; ?>
            </div>

            <div class="comments-box">
                <?php 
                $commenti = $postObj->leggiCommenti($row['id']);
                while ($c = $commenti->fetch(PDO::FETCH_ASSOC)): ?>
                    <div style="margin-bottom: 6px; border-bottom: 1px solid #222; padding-bottom: 4px;">
                        <strong style="color:#aaa;">u/<?= htmlspecialchars($c['username']) ?>:</strong> 
                        <?= htmlspecialchars($c['testo']) ?>
                    </div>
                <?php endwhile; ?>

                <?php if (isset($_SESSION['utente_id'])): ?>
                    <form method="POST" style="margin-top:8px; display:flex; gap:5px;">
                        <input type="hidden" name="post_id" value="<?= $row['id'] ?>">
                        <input type="text" name="testo_commento" placeholder="Scrivi un commento..." required style="flex:1; background:#1a1a1b; border:1px solid #343536; color:white; padding:5px;">
                        <button type="submit" name="nuovo_commento" style="background:#d32f2f; color:white; border:none; padding:5px 10px; cursor:pointer;">Invia</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>