<?php
session_start();

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $data = unserialize($_COOKIE['remember_me']);
    if ($data) {
        $_SESSION['user_id'] = $data['user_id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
    }
}

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])){
    echo json_encode(["logged_in" => false]);
    exit;
}
echo json_encode([
    "logged_in" => true,
    "username"  => $_SESSION['username'],
    "role"      => $_SESSION['role']
]);