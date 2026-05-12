<?php
// WishlistController.php
// Handles add, remove, and the wishlist page

session_start();
require_once 'config/db.php';
require_once 'app/models/WishlistModel.php';

// Must be logged in for all wishlist actions
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

$action  = $_GET['action'] ?? 'view';
$user_id = $_SESSION['user_id'];

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id  = (int)($_POST['item_id'] ?? 0);
    $redirect = $_POST['redirect'] ?? 'index.php?page=items';
    if ($item_id) addToWishlist($conn, $user_id, $item_id);
    header("Location: $redirect");
    exit;

} elseif ($action === 'remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id  = (int)($_POST['item_id'] ?? 0);
    $redirect = $_POST['redirect'] ?? 'index.php?page=wishlist';
    if ($item_id) removeFromWishlist($conn, $user_id, $item_id);
    header("Location: $redirect");
    exit;

} else {
    // default: show the wishlist page
    $wishlist = getUserWishlist($conn, $user_id);
    require 'app/views/user/wishlist.php';
}
