<?php
// ProfileController.php
// Shows the logged-in user's profile with UPPER(username) and avg rating.

session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Character-function query: UPPER(username) + average rating from ratings table.
$sql = "SELECT
            UPPER(u.username)       AS username_upper,
            u.username,
            u.email,
            u.role,
            u.created_at,
            COUNT(r.id)             AS total_ratings,
            ROUND(AVG(r.stars), 1)  AS avg_rating
        FROM users u
        LEFT JOIN ratings r ON u.id = r.seller_id
        WHERE u.id = $user_id
        GROUP BY u.id, u.username, u.email, u.role, u.created_at";

$res     = mysqli_query($conn, $sql);
$profile = mysqli_fetch_assoc($res);

require 'app/views/user/profile.php';
