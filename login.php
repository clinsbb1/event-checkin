<?php
session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include "db.php"; // your PDO connection

// Read request
$input = json_decode(file_get_contents("php://input"), true);

$username = trim($input["username"] ?? "");
$password = trim($input["password"] ?? "");

if ($username === "" || $password === "") {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["status" => "error", "message" => "Invalid login credentials"]);
    exit;
}

// Verify password
if (!password_verify($password, $user["password"])) {
    echo json_encode(["status" => "error", "message" => "Invalid login credentials"]);
    exit;
}

if($username == "admin1")
{
    // SUCCESS → store in session
    $_SESSION["admin_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
}
else{
    // SUCCESS → store in session
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
}



echo json_encode(["status" => "success"]);
exit;
