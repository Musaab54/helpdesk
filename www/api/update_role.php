<?php
session_start();
header("Content-Type: application/json");
require "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'customer') {
    echo json_encode(["ok" => false, "error" => "Not authorized"]);
    exit;
}

$user_id = $_POST['user_id'];
$role = $_POST['role'];

$stmt = $conn->prepare("UPDATE users SET role= ? WHERE id = ?");
$stmt->bind_param("si", $role, $user_id);
$stmt->execute();

echo json_encode(["ok" => true]);
