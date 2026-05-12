<?php
// MessageModel.php

function getMessagesByItem($conn, $item_id) {
    $item_id = (int)$item_id;
    $res = mysqli_query($conn, "SELECT messages.*, users.username
                                FROM messages
                                JOIN users ON messages.user_id = users.id
                                WHERE messages.item_id = $item_id
                                ORDER BY messages.created_at ASC");
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function addMessage($conn, $item_id, $user_id, $message) {
    $item_id = (int)$item_id;
    $user_id = (int)$user_id;
    $message = mysqli_real_escape_string($conn, $message);
    return mysqli_query($conn, "INSERT INTO messages (item_id, user_id, message)
                                VALUES ($item_id, $user_id, '$message')");
}
