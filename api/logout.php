<?php
require_once '../includes/auth.php';

session_unset();
session_destroy();

header('Content-Type: application/json');
echo json_encode(["success" => true]);
