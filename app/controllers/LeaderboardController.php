<?php
// LeaderboardController.php
// Public page — no login required

session_start();
require_once 'config/db.php';

// GROUP BY query: count transactions per seller and sum their earnings.
// UPPER() on username is applied in the view via PHP to keep the model simple.
$sql = "SELECT
            u.username,
            COUNT(t.id)             AS total_sales,
            SUM(t.amount)           AS total_earnings,
            ROUND(AVG(t.amount), 2) AS avg_sale_price
        FROM transactions t
        JOIN users u ON t.seller_id = u.id
        GROUP BY t.seller_id, u.username
        ORDER BY total_earnings DESC";

$res        = mysqli_query($conn, $sql);
$sellers    = mysqli_fetch_all($res, MYSQLI_ASSOC);

require 'app/views/user/leaderboard.php';
