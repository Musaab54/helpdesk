<?php
session_start();
header("Content-Type: application/json");
require "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'customer') {
    echo json_encode(["ok" => false, "error" => "Not authorized"]);
    exit;
}

$result = $conn->query("SELECT id, username, email, role FROM users"); 

$users = [];
while ($row = $result->fetch_assoc()){
    $users[] = $row;
}

echo json_encode(["ok" => true, "users" => $users]);