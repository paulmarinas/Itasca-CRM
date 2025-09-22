<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: https://program2.itascaplastics.com");
header("Access-Control-Allow-Credentials: true");

session_start([
    'cookie_lifetime' => 604800
]);

$email = $_SESSION['valid_user'] ?? '';

echo json_encode([
	'email' => $email,
	'key' => hash('sha256', 'itascaplasticssalt#1' . $email)
]);