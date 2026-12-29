<?php
session_start();
require "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["ok" => false, "error" => "Not logged in"]);
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT t.id, t.subject, t.body, t.status, t.created_at, u.username
     FROM tickets t JOIN users u ON u.id = t.user_id
     WHERE t.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    echo json_encode(["ok" => false, "error" => "Ticket not found"]);
    exit;
}

echo json_encode(["ok" => true, "ticket" => $ticket]);