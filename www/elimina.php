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

if ($id) {
    $db = (new Database())->getConnection();
    $postDao = new Post($db);
    $post = $postDao->readOne((int)$id);

    if (!$post || !$post->isAutore($utente_id)) {
        http_response_code(403);
        exit("Non puoi eliminare i post di altri utenti.");
    }

    $postDao->delete((int)$post->id, $utente_id);
}

header("Location: index.php");
exit;