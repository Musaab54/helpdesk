<?php
session_start();
require "db.php";
header("Content-Type: application/json");

function reply ($ok, $error = "") {
    echo json_encode(["ok" => $ok, "error" => $error]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    reply(false, "Not logged in");
}

$subject = trim($_POST['subject'] ?? "");
$body = trim($_POST['body'] ?? "");

if ($subject === "" || $body === "") {
    reply(false, "Subject and description are required");
}

$stmt = $conn->prepare("INSERT INTO tickets (user_id, subject, body) VALUES (?,?,?)");
$stmt->bind_param("iss", $_SESSION['user_id'], $subject, $body);
$stmt->execute();

reply(true);