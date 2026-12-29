<?php
session_start();
require "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["ok" => false, "error" => "Not logged in"]);
    exit;
}
$ticket_id = (int) ($_GET['ticket_id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT r.id, r.message, r.created_at, u.username, u.role
     FROM replies r JOIN users u ON u.id = r.user_id
     WHERE r.ticket_id = ?
     ORDER BY r.id ASC"
);
 $stmt->bind_param("i", $ticket_id);
 $stmt-> execute();
 $replies = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

 echo json_encode((["ok" => true, "replies" => $replies]));
