<?php
// TransactionModel.php

function createTransaction($conn, $item_id, $buyer_id, $seller_id, $amount, $type = 'direct') {
    $item_id   = (int)$item_id;
    $buyer_id  = (int)$buyer_id;
    $seller_id = (int)$seller_id;
    $amount    = (float)$amount;
    $type      = mysqli_real_escape_string($conn, $type);

    $q = "INSERT INTO transactions (item_id, buyer_id, seller_id, amount, type)
          VALUES ($item_id, $buyer_id, $seller_id, $amount, '$type')";
    mysqli_query($conn, $q);
    return mysqli_insert_id($conn);
}

function getTransactionsByUser($conn, $user_id) {
    $user_id = (int)$user_id;

    // JOIN query: pull buyer username, seller username, item title and price paid
    // in one go so the transactions page can display everything without extra queries.
    $sql = "SELECT
                t.id,
                t.amount,
                t.type,
                t.created_at,
                t.buyer_id,
                t.seller_id,
                i.title         AS item_title,
                buyer.username  AS buyer_name,
                seller.username AS seller_name
            FROM transactions t
            JOIN items  i      ON t.item_id   = i.id
            JOIN users  buyer  ON t.buyer_id  = buyer.id
            JOIN users  seller ON t.seller_id = seller.id
            WHERE t.buyer_id = $user_id OR t.seller_id = $user_id
            ORDER BY t.created_at DESC";

    $res = mysqli_query($conn, $sql);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function getTransactionById($conn, $txn_id) {
    $txn_id = (int)$txn_id;
    $res = mysqli_query($conn, "SELECT * FROM transactions WHERE id = $txn_id LIMIT 1");
    return mysqli_fetch_assoc($res);
}

// check if a transaction already exists for an item (to avoid duplicates on auction end)
function getTransactionByAuction($conn, $item_id) {
    $item_id = (int)$item_id;
    $res = mysqli_query($conn, "SELECT id FROM transactions WHERE item_id = $item_id AND type = 'auction' LIMIT 1");
    return mysqli_fetch_assoc($res);
}
