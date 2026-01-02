<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$user_id = "";
if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
} 


$today = date("Y-m-d");

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM checkins WHERE checkin_date = ? AND user_id = ?");
$stmt->execute([$today, $user_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "count" => intval($row["total"])
]);
exit;
