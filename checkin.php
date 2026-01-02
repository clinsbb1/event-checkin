<?php
// ----------------------------
// Session lifetime (6 hours)
// ----------------------------
ini_set('session.gc_maxlifetime', 6 * 60 * 60);
ini_set('session.cookie_lifetime', 6 * 60 * 60);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

// ----------------------------
// Auto-detect HTTPS
// ----------------------------
$isHttps = false;

if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    $isHttps = true;
}

if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $isHttps = true;
}

ini_set('session.cookie_secure', $isHttps ? 1 : 0);

// ----------------------------
// Start session
// ----------------------------
session_start();
header("Content-Type: application/json");

include("db.php");

// ----------------------------
// API-safe auth check (NO redirects)
// ----------------------------
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "status" => "unauthorized",
        "message" => "Session expired. Please log in again."
    ]);
    exit;
}


$user_id = "";
if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
} 


// ----------------------------
// Keep session alive during scanning
// ----------------------------
$_SESSION['last_activity'] = time();


// ----------------------------------------------------
// Read & sanitize input
// ----------------------------------------------------
$input = json_decode(file_get_contents("php://input"), true);
$ticketCode = strtoupper(
    preg_replace('/[^A-Z0-9]/', '', $input["ticket_code"] ?? "")
);

if (strlen($ticketCode) !== 5 || !preg_match('/^[A-Z0-9]{5}$/', $ticketCode)) {
    echo json_encode([
        "status" => "invalid",
        "message" => "Invalid code read"
    ]);
    exit;
}

// ----------------------------------------------------
// Helper: friendly datetime formatting
// ----------------------------------------------------
function formatDateTime($datetime) {
    $ts = strtotime($datetime);
    $day = date("j", $ts);

    $suffix = "th";
    if (!in_array($day % 100, [11,12,13])) {
        switch ($day % 10) {
            case 1: $suffix = "st"; break;
            case 2: $suffix = "nd"; break;
            case 3: $suffix = "rd"; break;
        }
    }

    return date("D, M. ", $ts) . $day . $suffix . date(" Y • h:i A", $ts);
}

// ----------------------------------------------------
// 1. Fetch ticket + event (indexed lookup)
// ----------------------------------------------------
$stmt = $pdo->prepare("
    SELECT 
        t.id AS ticket_id,
        t.class,
        t.table_number,
        e.name AS event_name,
        e.start_date,
        e.end_date
    FROM tickets t
    INNER JOIN events e ON e.id = t.event_id
    WHERE t.ticket_code = ?
    LIMIT 1
");
$stmt->execute([$ticketCode]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    echo json_encode([
        "status" => "invalid",
        "message" => "Ticket not found"
    ]);
    exit;
}

$today = date("Y-m-d");

// ----------------------------------------------------
// 2. Event date validation
// ----------------------------------------------------
if ($today < $ticket["start_date"]) {
    echo json_encode([
        "status" => "not_started",
        "event_name" => $ticket["event_name"]
    ]);
    exit;
}

if ($today > $ticket["end_date"]) {
    echo json_encode([
        "status" => "expired",
        "event_name" => $ticket["event_name"]
    ]);
    exit;
}

// ----------------------------------------------------
// 3. Attempt INSERT directly (FAST PATH)
//    DB UNIQUE INDEX enforces one check-in per day
// ----------------------------------------------------
try {
    $stmt = $pdo->prepare("
        INSERT INTO checkins (ticket_id, checkin_date, checkin_time, user_id)
        VALUES (?, ?, NOW(), ?)
    ");
    $stmt->execute([$ticket["ticket_id"], $today, $user_id]);

    echo json_encode([
        "status" => "success",
        "event_name" => $ticket["event_name"],
        "class" => $ticket["class"],
        "table_number" => $ticket["table_number"],
        "checked_in_at" => formatDateTime(date("Y-m-d H:i:s"))
    ]);
    exit;

} catch (PDOException $e) {

    // ------------------------------------------------
    // Duplicate entry → already checked in today
    // ------------------------------------------------
    if ($e->errorInfo[1] == 1062) {

        $stmt = $pdo->prepare("
            SELECT checkin_time
            FROM checkins
            WHERE ticket_id = ? AND checkin_date = ?
            LIMIT 1
        ");
        $stmt->execute([$ticket["ticket_id"], $today]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "already_checked_in",
            "event_name" => $ticket["event_name"],
            "class" => $ticket["class"],
            "table_number" => $ticket["table_number"],
            "checked_in_at" => formatDateTime($existing["checkin_time"])
        ]);
        exit;
    }

    // Unexpected DB error
    echo json_encode([
        "status" => "invalid",
        "message" => "Check-in failed"
    ]);
    exit;
}
