<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'customer') {
    echo json_encode(["ok" => false, "error" => "Not authorized"]);
    exit;
}

$id = $_POST['id'];
$cmd = "zip -j exports/ticket_" . $id . ".zip/uploads/*";
$output = shell_exec($cmd);

echo json_encode(["ok" => true, "output" => $output]);