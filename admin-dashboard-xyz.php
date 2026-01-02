<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: index");
    exit;
}

include "db.php";

$today = date("Y-m-d");

// Fetch all checkins
$stmt = $pdo->query("
    SELECT 
        t.ticket_code,
        t.class,
        t.table_number,
        e.name AS event_name,
        c.checkin_time,
        COALESCE(u.username, 'System / Unknown') AS checked_in_by
    FROM checkins c
    JOIN tickets t ON c.ticket_id = t.id
    JOIN events e ON t.event_id = e.id
    LEFT JOIN users u ON c.user_id = u.id
    ORDER BY c.checkin_time DESC
");

$checkins = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Total checked in today
$stmtToday = $pdo->prepare("
    SELECT COUNT(*) FROM checkins
    WHERE checkin_date = ?
");
$stmtToday->execute([$today]);
$totalToday = $stmtToday->fetchColumn();

// Total checked in overall
$stmtAll = $pdo->query("SELECT COUNT(*) FROM checkins");
$totalAll = $stmtAll->fetchColumn();


$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE username != 'admin1'");
$totalStaff = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Checkins</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Dashboard</h2>
        <div>
        <a href="admin-upload-xyz" class="btn btn-secondary">Upload Tickets</a>
        <a href="admin-all-tickets-xyz" class="btn btn-secondary">All Tickets</a>
        <a href="admin-add-staff-xyz" class="btn btn-secondary">Staff</a>
        </div>
        <a href="logout" class="btn btn-warning">Logout</a>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="text-muted">Total Checked In Today</h5>
                    <h2 class="fw-bold text-success"><?= $totalToday ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="text-muted">Total Check-ins Overall</h5>
                    <h2 class="fw-bold text-primary"><?= $totalAll ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="text-muted">Total Staff Users</h5>
                    <h2 class="fw-bold text-info"><?= $totalStaff ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-4">All Check-Ins</h4>
            <table id="checkinsTable" class="display nowrap table table-striped" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th>S/N</th>
                        <th>Ticket Code</th>
                        <th>Event</th>
                        <th>Class</th>
                        <th>Table</th>
                        <th>Check-in Time</th>
                        <th>Staff</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sn = 1; foreach ($checkins as $row): ?>
                    <tr>
                        <td><?= $sn++ ?>.</td>
                        <td><?= htmlspecialchars($row["ticket_code"]) ?></td>
                        <td><?= htmlspecialchars($row["event_name"]) ?></td>
                        <td><?= htmlspecialchars($row["class"]) ?></td>
                        <td><?= $row["table_number"] ?: "-" ?></td>
                        <td><?= date("D, M jS Y • h:i A", strtotime($row["checkin_time"])) ?></td>
                        <td>
                            <span>
                                <?= htmlspecialchars($row["checked_in_by"]) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<!-- Dependencies -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
$(document).ready(function() {
    $('#checkinsTable').DataTable({
        responsive: true,
        pageLength: 25,
        dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf', 'print'
        ]
    });
});
</script>

</body>
</html>
