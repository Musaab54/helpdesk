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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowed = ["full_name", "email", "role"];
    $sets = [];
    $values = [];
    $types = "";

    foreach ($allowed as $field) {
        if (isset($_POST[$field])) {
            $sets[] =  $field . " = ?";
            $values[] = $_POST[$field];
            $types .= "s";
        }
    }

    if (count($sets) === 0) {
        reply(false, "Nothing to update");
    }

    $values[] = $_SESSION['user_id'];
    $types .= "i";

    try {
        $sql = "UPDATE users SET " . implode(", ", $sets) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    } catch(mysqli_sql_exception $e) {
        reply(false, "Could not update profile");
    }

    reply(true);

}

$stmt = $conn->prepare("SELECT username, email, full_name, role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

echo json_encode(["ok" => true, "user" => $user]);