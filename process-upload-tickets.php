<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: index");
    exit;
}

include "db.php";

if (!isset($_FILES["csv_file"]) || $_FILES["csv_file"]["error"] !== 0) {
    die("Error uploading CSV.");
}

$filename = $_FILES["csv_file"]["tmp_name"];
$handle = fopen($filename, "r");

if (!$handle) {
    die("Unable to open CSV file.");
}

$header = fgetcsv($handle); // skip header

$inserted = 0;
$skipped = 0;

$groups = [
    "invalid_code"   => [],
    "invalid_event"  => [],
    "duplicate"      => [],
    "sql_error"      => [],
];

// Prepare insert
$stmt = $pdo->prepare("
    INSERT INTO tickets (ticket_code, event_id, class, table_number)
    VALUES (?, ?, ?, ?)
");

$rowNumber = 1;

while (($row = fgetcsv($handle)) !== false) {

    $rowNumber++;

    $ticket_code  = strtoupper(trim($row[0] ?? ""));
    $event_id     = intval($row[1] ?? 0);
    $class        = trim($row[2] ?? "");
    $table_number = trim($row[3] ?? "");

    // 1️⃣ Invalid code
    if ($ticket_code === "" || strlen($ticket_code) !== 5) {
        $skipped++;
        $groups["invalid_code"][] = $ticket_code;
        continue;
    }

    // 2️⃣ Invalid event ID
    if ($event_id < 1) {
        $skipped++;
        $groups["invalid_event"][] = $event_id;
        continue;
    }

    // 3️⃣ Try inserting
    try {
        $stmt->execute([$ticket_code, $event_id, $class, $table_number ?: null]);
        $inserted++;

    } catch (Exception $e) {
        $skipped++;

        if (strpos($e->getMessage(), "Duplicate entry") !== false) {
            $groups["duplicate"][] = $ticket_code;
        } else {
            $groups["sql_error"][] = $ticket_code;
        }
    }
}

fclose($handle);

// Helper to show grouped errors
function showGroup($label, $items) {
    if (count($items) === 0) return "";

    $count = count($items);
    $examples = array_slice($items, 0, 5); // limit output

    return "
        <li>
            <strong>$label ($count rows)</strong><br>
            <small>Examples: " . implode(", ", $examples) . "</small>
        </li>
    ";
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>CSV Upload Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm p-4">

        <h3 class="fw-bold mb-3">CSV Upload Results</h3>

        <p><strong>Inserted:</strong> <?= $inserted ?></p>
        <p><strong>Skipped:</strong> <?= $skipped ?></p>

        <hr>

        <h5 class="fw-bold">Skipped Reasons</h5>
        <ul class="text-danger">

            <?= showGroup("Invalid Ticket Code", $groups["invalid_code"]) ?>
            <?= showGroup("Invalid Event ID", $groups["invalid_event"]) ?>
            <?= showGroup("Duplicate Code", $groups["duplicate"]) ?>
            <?= showGroup("Other SQL Errors", $groups["sql_error"]) ?>

        </ul>

        <a href="admin-upload-xyz" class="btn btn-secondary mt-3">⬅ Upload Another</a>
        <a href="admin-dashboard-xyz" class="btn btn-primary mt-3">View Check-ins</a>

    </div>
</div>

</body>
</html>
