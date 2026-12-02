<?php
session_start();
require_once 'Database.php';
require_once 'Utente.php';

$errore = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = (new Database())->getConnection();
    $utente = new Utente($db);
    $dati_utente = $utente->login($_POST['username'], $_POST['password']);

    if ($dati_utente) {
        $_SESSION['utente_id'] = $dati_utente['id'];
        $_SESSION['username'] = $dati_utente['username'];
        header("Location: index.php");
        exit;
    } else {
        $errore = "Credenziali non valide!";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Login - r/ACMilan</title></head>
<body>
    <h2>Accedi a r/ACMilan</h2>
    <?php if(isset($_GET['registrato'])) echo "<p style='color:green'>Registrazione completata! Ora accedi.</p>"; ?>
    <?php if($errore) echo "<p style='color:red'>$errore</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Entra</button>
    </form>
    <p>Non hai un account? <a href="registra.php">Registrati</a> | <a href="index.php">Torna alla Home</a></p>
</body>
</html>