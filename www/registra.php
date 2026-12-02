<?php
session_start();
require_once 'Database.php';
require_once 'Utente.php';

$messaggio = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = (new Database())->getConnection();
    $utente = new Utente($db);
    
    if ($utente->registra($_POST['username'], $_POST['password'])) {
        header("Location: login.php?registrato=1");
        exit;
    } else {
        $messaggio = "Errore: Username già in uso!";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Registrati - r/ACMilan</title></head>
<body>
    <h2>Unisciti a r/ACMilan</h2>
    <?php if($messaggio) echo "<p style='color:red'>$messaggio</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Scegli username" required><br><br>
        <input type="password" name="password" placeholder="Scegli password" required><br><br>
        <button type="submit">Registrati</button>
    </form>
    <p>Hai già un account? <a href="login.php">Accedi qui</a></p>
</body>
</html>