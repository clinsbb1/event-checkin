<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: index");
    exit;
}

include "db.php";

$draw   = intval($_GET['draw']);
$start  = intval($_GET['start']);
$length = intval($_GET['length']);

$search = $_GET['search']['value'] ?? "";

// Base query (join checkins)
$baseQuery = "
    SELECT 
        t.ticket_code,
        t.class,
        t.table_number,
        e.name AS event_name,
        c.checkin_time
    FROM tickets t
    JOIN events e ON t.event_id = e.id
    LEFT JOIN checkins c ON t.id = c.ticket_id
";

// Filtering
$where = "";

if ($search !== "") {
    $safe = "%$search%";
    $where = " WHERE 
        t.ticket_code LIKE ? OR
        t.class LIKE ? OR
        t.table_number LIKE ? OR
        e.name LIKE ?
    ";
}

// Count total rows
$totalStmt = $pdo->query("SELECT COUNT(*) FROM tickets");
$totalRecords = $totalStmt->fetchColumn();

// Count filtered rows
if ($where) {
    $countStmt = $pdo->prepare("
        SELECT COUNT(*) FROM tickets t
        JOIN events e ON t.event_id = e.id
        LEFT JOIN checkins c ON t.id = c.ticket_id
        $where
    ");
    $countStmt->execute([$safe, $safe, $safe, $safe]);
    $filteredRecords = $countStmt->fetchColumn();
} else {
    $filteredRecords = $totalRecords;
}

// Fetch paginated data
$sql = $baseQuery . $where . " LIMIT $start, $length";

$stmt = $where ? $pdo->prepare($sql) : $pdo->prepare($baseQuery . " LIMIT $start, $length");

if ($where) {
    $stmt->execute([$safe, $safe, $safe, $safe]);
} else {
    $stmt->execute();
}

$data = [];
$serial = $start + 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $status = $row["checkin_time"]
        ? "<span class='badge bg-success'>Checked-in</span>"
        : "<span class='badge bg-secondary'>Not Checked-in</span>";

    $data[] = [
        "sn"            => $serial++,
        "ticket_code"   => $row["ticket_code"],
        "event_name"    => $row["event_name"],
        "class"         => $row["class"],
        "table_number"  => $row["table_number"] ?: "-",
        "status"        => $status,
        "checked_in_at" => $row["checkin_time"] ?: "-",
    ];
}

echo json_encode([
    "draw"            => $draw,
    "recordsTotal"    => $totalRecords,
    "recordsFiltered" => $filteredRecords,
    "data"            => $data
]);
