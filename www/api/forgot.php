<?php
require "db.php";
header("Content-Type: application/json");

$username = trim($_GET['username'] ?? "");

$stmt = $conn->prepare("SELECT id from users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["ok" => false, "error" => "No such user"]);
    exit;
}

$token = bin2hex(random_bytes(16));

$stmt = $conn->prepare("INSERT INTO password_resets (user_id, token) VALUES (?, ?)");
$stmt->bind_param("is", $user['id'], $token);
$stmt-> execute();

echo json_encode(["ok" => true, "token" => $token]);
