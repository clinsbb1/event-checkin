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
<title>All Tickets – Admin</title>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
    body {
        background: #f8f9fa;
        font-family: 'Poppins', sans-serif;
        padding: 30px;
    }
    .container {
        max-width: 1200px;
    }
</style>

</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">All Tickets (Checked-in & Not Checked-in)</h2>
        <a href="admin-dashboard-xyz" class="btn btn-secondary">Dashboard</a>
    </div>

    <table id="ticketsTable" class="display nowrap table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Ticket Code</th>
                <th>Event</th>
                <th>Class</th>
                <th>Table</th>
                <th>Status</th>
                <th>Checked-in Time</th>
            </tr>
        </thead>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
$(document).ready(function () {

    let table = $('#ticketsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "fetch-tickets.php",
        pageLength: 25,
        lengthMenu: [25, 50, 100, 250, 500],

        columns: [
            { data: "sn", orderable: false },
            { data: "ticket_code" },
            { data: "event_name" },
            { data: "class" },
            { data: "table_number" },
            { data: "status" },
            { data: "checked_in_at" },
        ],

        dom: 'Bfrtip',
        buttons: [
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5',
            'print'
        ],

        order: [[1, "asc"]]
    });

});
</script>

</body>
</html>
