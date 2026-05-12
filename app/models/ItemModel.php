<?php
// ItemModel.php

function getAllItems($conn) {
    $result = mysqli_query($conn, "SELECT items.*, users.username as seller_name
                                   FROM items
                                   JOIN users ON items.seller_id = users.id
                                   WHERE items.status = 'available'
                                   ORDER BY items.created_at DESC");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getItemById($conn, $id) {
    $id = (int)$id;
    $res = mysqli_query($conn, "SELECT items.*, users.username as seller_name
                                FROM items
                                JOIN users ON items.seller_id = users.id
                                WHERE items.id = $id LIMIT 1");
    return mysqli_fetch_assoc($res);
}

function getItemsBySeller($conn, $seller_id) {
    $seller_id = (int)$seller_id;
    $res = mysqli_query($conn, "SELECT * FROM items WHERE seller_id = $seller_id ORDER BY created_at DESC");
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function addItem($conn, $seller_id, $title, $desc, $price, $category, $image = '') {
    $seller_id = (int)$seller_id;
    $title     = mysqli_real_escape_string($conn, $title);
    $desc      = mysqli_real_escape_string($conn, $desc);
    $price     = (float)$price;
    $category  = mysqli_real_escape_string($conn, $category);
    $image     = mysqli_real_escape_string($conn, $image);

    $q = "INSERT INTO items (seller_id, title, description, price, category, image)
          VALUES ($seller_id, '$title', '$desc', $price, '$category', '$image')";
    return mysqli_query($conn, $q);
}

function deleteItem($conn, $item_id, $seller_id) {
    // make sure only the owner can delete
    $item_id   = (int)$item_id;
    $seller_id = (int)$seller_id;
    return mysqli_query($conn, "DELETE FROM items WHERE id=$item_id AND seller_id=$seller_id");
}

// Subquery: find items that have at least one bid higher than the overall average.
// The inner SELECT calculates AVG(amount) across ALL bids; the outer WHERE filters
// auction IDs that contain at least one bid beating that average.
function getHotItems($conn) {
    $sql = "SELECT DISTINCT
                i.id,
                i.title,
                i.category,
                i.price,
                i.image,
                u.username AS seller_name,
                a.current_bid,
                a.id       AS auction_id
            FROM items i
            JOIN auctions a ON a.item_id = i.id
            JOIN users    u ON i.seller_id = u.id
            WHERE a.status = 'active'
              AND a.id IN (
                  SELECT DISTINCT auction_id
                  FROM bids
                  WHERE amount > (SELECT AVG(amount) FROM bids)
              )
            ORDER BY a.current_bid DESC
            LIMIT 6";

    $res = mysqli_query($conn, $sql);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function markItemSold($conn, $item_id) {
    $item_id = (int)$item_id;
    return mysqli_query($conn, "UPDATE items SET status='sold' WHERE id=$item_id");
}
