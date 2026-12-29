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
    "SELECT id, filename, original_name, uploaded_at
     FROM attachments WHERE ticket_id = ? ORDER BY id ASC"
);

$stmt->bind_param("i", $ticket_id);
$stmt->execute();
$files = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode(["ok" => true, "files" => $files]);