<?php
session_start();
require "db.php";
header("Content-Type: application/json");

function reply($ok, $error = "") {
    echo json_encode(["ok" => $ok, "error" => $error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(false, "POST only.");
}

$username = $_POST['username'] ?? '';
$hash = md5($_POST['password'] ?? '');

$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $hash);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    reply(false, "Invalid username or password.");
}

session_regenerate_id(true);
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $user['role'];

if(isset($_POST['remember'])) {
    $data = [
        "user_id" => $user['id'],
        "username" => $user['username'],
        "role" => $user['role']
        ];
        setcookie("remember_me", serialize($data), time() + 60 * 60 * 24 * 30, "/");
}

reply(true);