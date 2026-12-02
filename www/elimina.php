<?php
require_once 'Database.php';
require_once 'Partita.php';

$database = new Database();
$db = $database->getConnection();
$partita = new Partita($db);

$messaggio = "";

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_da_eliminare = $_GET['id'];
    if ($partita->delete($id_da_eliminare)) {
        $messaggio = "<p style='color: green;'>Partita eliminata con successo!</p>";
    } else {
        $messaggio = "<p style='color: red;'>Errore durante l'eliminazione della partita.</p>";
    }
}

$stmt = $partita->readAll();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>AC Milan - Elimina Partite</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; }
        nav { background-color: #8B0000; padding: 15px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .container { padding: 20px; max-width: 900px; margin: 20px auto; background: white; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #000; color: #ff3333; }
        .btn-delete { background-color: #cc0000; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-delete:hover { background-color: #990000; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home Partite</a>
        <a href="inserisci.php">Aggiungi Partita</a>
    </nav>

    <div class="container">
        <h1>Eliminazione Partite</h1>
        <p>Seleziona una partita dall'elenco per rimuoverla dalla community.</p>
        
        <?php echo $messaggio; ?>

        <table>
            <tr>
                <th>Data</th>
                <th>Partita</th>
                <th>Competizione</th>
                <th>Azione</th>
            </tr>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['data_partita']); ?></td>
                <td><strong>Milan vs <?php echo htmlspecialchars($row['avversario']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['tipo_partita']); ?></td>
                <td>
                    <a href="elimina.php?action=delete&id=<?php echo $row['id']; ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Sei sicuro di voler eliminare la partita Milan vs <?php echo htmlspecialchars($row['avversario']); ?>?');">
                       Elimina
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>
</html>