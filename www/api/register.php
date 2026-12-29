<?php
require "db.php";
header("Content-Type: application/json");

function reply($ok, $error = "") {
    echo json_encode(["ok" => $ok, "error" => $error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(false, "POST only.");
}

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    reply(false, "All fields are required.");
}

$check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$check->bind_param("ss", $username, $email);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    reply(false, "Username or email already taken.");
}

$hash = md5($password);
$insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$insert->bind_param("sss", $username, $email, $hash);
$insert->execute();

reply(true);