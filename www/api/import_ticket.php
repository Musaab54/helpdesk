<?php 
session_start();
header("Content-Type: application/json");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] === 'customer') {
    echo json_encode(["ok" => false, "error" => "Not authorized"]);
    exit;
}

$xml_data = file_get_contents("php://input");

$xml = simplexml_load_string($xml_data, "SimpleXMLElement", LIBXML_NOENT);

if ($xml === false) {
    echo json_encode(["ok" => false, "error" => "Invalid XML"]);
    exit;
}

$subject = (string) $xml->subject;
$message = (string) $xml->message;

echo json_encode(["ok" => true, "subject" => $subject, "message" => $message]);
