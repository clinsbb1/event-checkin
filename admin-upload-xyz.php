<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: index");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload Ticket CSV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Upload Ticket CSV</h2>
        <a href="admin-dashboard-xyz" class="btn btn-secondary">Dashboard</a>
    </div>

    <div class="card shadow-sm p-4">
        <h5 class="mb-3">Upload CSV File</h5>

        <form action="process-upload-tickets.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-semibold">Select CSV file</label>
                <input type="file" name="csv_file" accept=".csv" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg mt-2">Upload CSV</button>
        </form>

        <p class="mt-4 text-muted">
            <strong>CSV Format Required:</strong><br>
            ticket_code, event_id, class, table_number
            <br><a href="ticket_sample.csv" target="_blank">Download sample</a>
        </p>
    </div>

</div>

</body>
</html>
