<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: index");
    exit;
}

$message = "";
$success = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username === "" || $password === "") {
        $message = "All fields are required.";
    }
    elseif (strtolower($username) === "admin1") {
        $message = "Username 'admin1' is not allowed.";
    }
    elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    }
    else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare(
                "INSERT INTO users (username, password, created_at) VALUES (?, ?, NOW())"
            );
            $stmt->execute([$username, $hash]);
            $success = 1;

            $message = "Staff account created successfully.";
        } catch (Exception $e) {
            $message = "Username already exists.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <center><a class="text-center"
        data-bs-toggle="modal"
        data-bs-target="#staffListModal"
        onclick="loadStaffList()" href="javascript:void(0)">
    <i class="bi bi-people"></i> View All Staff
</a></center>

    <div class="card shadow-sm p-4 mx-auto mt-3" style="max-width:500px">
        <h4 class="fw-bold mb-3">Add Staff User</h4>

        <?php if ($message): ?>
            <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" required>
                <small class="text-muted">Username <b>admin1</b> is reserved.</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100 fw-bold">
                Create Staff Account
            </button>
        </form>

        <a href="admin-dashboard-xyz" class="btn btn-link mt-3">← Back to Dashboard</a>
    </div>
</div>




<!-- Staff List Modal -->
<div class="modal fade" id="staffListModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius:20px;">
      
      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-people"></i> Staff Users
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div id="staffListLoader" class="text-center py-4">
          <div class="spinner-border text-primary"></div>
        </div>

        <table class="table table-striped d-none" id="staffTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Username</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody id="staffTableBody"></tbody>
        </table>
      </div>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function loadStaffList() {
    const loader = document.getElementById("staffListLoader");
    const table  = document.getElementById("staffTable");
    const tbody  = document.getElementById("staffTableBody");

    loader.classList.remove("d-none");
    table.classList.add("d-none");
    tbody.innerHTML = "";

    fetch("fetch-staff.php")
        .then(res => res.json())
        .then(data => {
            loader.classList.add("d-none");
            table.classList.remove("d-none");

            if (!data.length) {
                tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted">
                    No staff found
                </td></tr>`;
                return;
            }

            data.forEach((row, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}.</td>
                        <td><strong>${row.username}</strong></td>
                        <td>${new Date(row.created_at).toLocaleString('en-GB', {
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true
                        }).replace(',', '').replace(/(\d{1,2}) (\w{3})\./, '$1$2.')}</td>
                    </tr>
                `;
            });
        })
        .catch(() => {
            loader.innerHTML = "<p class='text-danger'>Failed to load staff list.</p>";
        });
}
</script>

</body>
</html>
