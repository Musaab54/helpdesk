<?php
session_start();
require "db.php";
header("Content-Type: application/json");

function reply($ok, $error = "") {
    echo json_encode(["ok" => $ok, "error" => $error]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    reply(false, "Not logged in");
}

$ticket_id = (int) ($_POST['ticket_id'] ?? 0);
$body = trim($_POST['body'] ?? "");

if ($ticket_id === 0 || $body === "") {
    reply(false, "Reply cannot be empty");
}

$stmt = $conn->prepare("INSERT INTO replies (ticket_id, user_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $ticket_id, $_SESSION['user_id'], $body);
$stmt->execute();

reply(true);