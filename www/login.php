<?php
session_start();
require_once 'Database.php';
require_once 'Utente.php';

$errore = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = (new Database())->getConnection();
    $utente = new Utente($db);
    $dati = $utente->login(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');

    if ($dati) {
        $_SESSION['utente_id'] = (int)$dati['id'];
        $_SESSION['username'] = $dati['username'];
        header("Location: index.php");
        exit;
    }
    $errore = "Credenziali non valide.";
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Login - ACMilan</title></head>
<body>
    <h2>Accedi a ACMilan</h2>
    <?php if (isset($_GET['registrato'])): ?>
        <p style="color:green;">Registrazione completata! Ora puoi accedere.</p>
    <?php endif; ?>
    <?php if ($errore !== ""): ?>
        <p style="color:red;"><?= htmlspecialchars($errore) ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Accedi</button>
    </form>
    <p>Non hai un account? <a href="registra.php">Registrati</a></p>
</body>
</html>