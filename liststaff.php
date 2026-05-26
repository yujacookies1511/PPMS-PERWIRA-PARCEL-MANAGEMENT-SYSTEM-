<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID']) || strtolower($_SESSION['staff_role']) !== 'admin') {
    header("Location: login-staff.php");
    exit;
}

// Fetch staff
$staffList = $conn->query("SELECT StaffID, StaffName, S_email, S_phone, role FROM Staff");

// Fetch runners from updated Runner table (master data)
$runnerList = $conn->query("SELECT RunnerID, runner_name, runner_phone, runner_email FROM Runner");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff & Runner List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">People List</h5>
      <a href="admin-dashboard.php" class="btn btn-light btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
      </a>
    </div>
    <div class="card-body">
      <!-- Tabs -->
      <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
          <a class="nav-link active" data-bs-toggle="tab" href="#staff">Staff List</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="tab" href="#runner">Runner List</a>
        </li>
      </ul>

      <div class="tab-content">
        <!-- Staff List -->
        <div class="tab-pane fade show active" id="staff">
          <table id="staffTable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Staff ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $staffList->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['StaffID']) ?></td>
                  <td><?= htmlspecialchars($row['StaffName']) ?></td>
                  <td><?= htmlspecialchars($row['S_email']) ?></td>
                  <td><?= htmlspecialchars($row['S_phone']) ?></td>
                  <td><span class="badge bg-secondary"><?= htmlspecialchars($row['role']) ?></span></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- Runner List -->
        <div class="tab-pane fade" id="runner">
          <table id="runnerTable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Runner ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $runnerList->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['RunnerID']) ?></td>
                  <td><?= htmlspecialchars($row['runner_name']) ?></td>
                  <td><?= htmlspecialchars($row['runner_phone']) ?></td>
                  <td><?= htmlspecialchars($row['runner_email']) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function () {
  $('#staffTable, #runnerTable').DataTable({
    dom: 'Bfrtip',
    buttons: [
      { extend: 'excelHtml5', className: 'btn btn-success btn-sm', text: 'Export to Excel' },
      { extend: 'pdfHtml5', className: 'btn btn-danger btn-sm', text: 'Export to PDF', orientation: 'landscape' }
    ]
  });
});
</script>

</body>
</html>
