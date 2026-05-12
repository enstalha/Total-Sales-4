<?php
// WishlistModel.php

// Check if an item is already in the user's wishlist
function isInWishlist($conn, $user_id, $item_id) {
    $user_id = (int)$user_id;
    $item_id = (int)$item_id;
    $res = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id=$user_id AND item_id=$item_id LIMIT 1");
    return mysqli_num_rows($res) > 0;
}

// Add item to wishlist -- silently skips if already there
function addToWishlist($conn, $user_id, $item_id) {
    if (isInWishlist($conn, $user_id, $item_id)) return; // no duplicates
    $user_id = (int)$user_id;
    $item_id = (int)$item_id;
    mysqli_query($conn, "INSERT INTO wishlist (user_id, item_id) VALUES ($user_id, $item_id)");
}

// Remove item from wishlist
function removeFromWishlist($conn, $user_id, $item_id) {
    $user_id = (int)$user_id;
    $item_id = (int)$item_id;
    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id=$user_id AND item_id=$item_id");
}

// Get all wishlisted items for a user, with item details
function getUserWishlist($conn, $user_id) {
    $user_id = (int)$user_id;
    $res = mysqli_query($conn, "SELECT w.id AS wishlist_id, w.added_at,
                                       i.id AS item_id, i.title, i.price, i.image, i.status
                                FROM wishlist w
                                JOIN items i ON w.item_id = i.id
                                WHERE w.user_id = $user_id
                                ORDER BY w.added_at DESC");
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}
