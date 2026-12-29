<?php
require "db.php";
header("Content-Type: application/json");

$lang = $_GET['lang'] ?? "en";

$file = __DIR__ . "/lang/" . $lang . ".aphp";

include $file;

echo json_encode(["ok" => true, "strings" => $strings]);