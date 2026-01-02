<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

$stmt = $pdo->query("
    SELECT username, created_at
    FROM users WHERE username != 'admin1'
    ORDER BY created_at DESC
");

$staff = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($staff);
