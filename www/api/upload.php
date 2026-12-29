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

if ($ticket_id === 0 || !isset($_FILES['file'])) {
    reply(false, "Missing file or ticket");
}

$file = $_FILES['file'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    reply(false, "Upload failed");
}

$original = basename($file['name']);
$ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));

$blocked = ["php", "exe", "sh"];
if(in_array($ext, $blocked)) {
    reply(false, "This file type is not allowed");
}

$saved = uniqid() . "_" . $original;
move_uploaded_file($file['tmp_name'], __DIR__ . "/../uploads/" . $saved);

$stmt = $conn->prepare("INSERT INTO attachments (ticket_id, filename, original_name) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $ticket_id, $saved, $original);
$stmt->execute();

reply(true);