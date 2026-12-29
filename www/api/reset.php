<?php
require "db.php";
header("Content-Type: application/json");

function reply($ok, $error = "") {
    echo json_encode(["ok" => $ok, "error" => $error]);
    exit;
}

$token = $_POST['token'] ?? "";
$new_password = $_POST['new_password'] ?? "";

if ($token === "" || $new_password === "") {
    reply(false, "Token and new password are required");
}

$stmt = $conn->prepare("SELECT id, user_id, token FROM password_resets ORDER BY id DESC");
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$match = null;
foreach($rows as $row)
    if($row['token'] == $token){
        $match = $row;
        break;
    }

if (!$match) {
reply(false, "Invalid token");
}   

$hashed = md5($new_password);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hashed, $match['user_id']);
$stmt->execute();

reply(true);