<?php
session_start();
require "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["ok" => false, "error" => "Not logged in"]);
    exit;
}

if ($_SESSION['role' ] === 'customer') {
    $stmt = $conn ->prepare(
        "SELECT t.id, t.subject, t.status, t.created_at, u.username
         FROM tickets t JOIN users u ON u.id = t.user_id
         WHERE t.user_id = ? 
         ORDER BY t.id DESC"
    );
    $stmt->bind_param("i", $_SESSION['user_id']);
} else {
    $stmt = $conn->prepare(
        "SELECT t.id, t.subject, t.status, t.created_at, u.username
         FROM tickets t JOIN users u ON u.id = t.user_id
         ORDER BY t.id DESC"
    );
}
$stmt->execute();
$tickets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode(["ok" => true, "tickets" => $tickets]);