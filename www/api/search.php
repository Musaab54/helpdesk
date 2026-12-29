<?php
session_start();
require "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["ok" => false, "error" => "Not logged in"]);
    exit;
}

$q = $_GET['q'] ?? "";

$sql = "SELECT t.id, t.subject, t.status, t.created_at, u.username
        FROM tickets t JOIN users u ON u.id = t.user_id
        WHERE t.subject LIKE '%" . $q . "%'";

if ($_SESSION['role'] === 'customer') {
    $sql .= " AND t.user_id = " . (int) $_SESSION['user_id'];
}

$sql .= " ORDER BY t.id DESC";
 
$result = $conn->query($sql);
$tickets = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(["ok" => true, "tickets" => $tickets]);