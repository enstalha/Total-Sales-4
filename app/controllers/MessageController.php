<?php
// MessageController.php

session_start();
require_once 'config/db.php';
require_once 'app/models/MessageModel.php';

$item_id = (int)($_GET['item_id'] ?? 0);

if (!$item_id) {
    header("Location: index.php?page=items");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $msg = trim($_POST['message'] ?? '');
    if (!empty($msg)) {
        addMessage($conn, $item_id, $_SESSION['user_id'], $msg);
    }
    header("Location: index.php?page=items&action=detail&id=$item_id");
    exit;
}

// not a POST -- shouldn't land here directly, just go back to item
header("Location: index.php?page=items&action=detail&id=$item_id");
exit;
