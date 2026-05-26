<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID'])) {
    header("Location: login-staff.php");
    exit;
}

$isAdmin = strtolower($_SESSION['staff_role']) === 'admin';

// Base query
$sql = "
    SELECT P.ItemNumber, P.TrackingNumber, P.status, P.Date_received, P.Date_handed, 
           P.parcel_colour, C.courier_name
    FROM Parcel P
    LEFT JOIN Courier C ON P.CourierID = C.CourierID
    WHERE 1
";

// Optional filters
$conditions = [];
$params = [];
$types = "";

if (!empty($_GET['status'])) {
    $conditions[] = "P.status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

if (!empty($_GET['start']) && !empty($_GET['end'])) {
    $conditions[] = "DATE(P.Date_received) BETWEEN ? AND ?";
    $params[] = $_GET['start'];
    $params[] = $_GET['end'];
    $types .= "ss";
}

// Append conditions
if ($conditions) {
    $sql .= " AND " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY P.ItemNumber DESC";

// Prepare + bind if needed
$stmt = $conn->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Parcel List with Filters</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Parcel List</h5>
        <a href="admin-dashboard.php" class="btn btn-light btn-sm">
    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
  </a>
</div>

    </div>
    <div class="card-body">
      <!-- Filters -->
      <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
          <label>Status</label>
          <select name="status" class="form-select">
            <option value="">All</option>
            <?php
            $statuses = ["Pending", "Ready for Pickup", "Delivered", "Overdue", "In Store", "Missing"];
            foreach ($statuses as $status) {
              $selected = ($_GET['status'] ?? '') === $status ? 'selected' : '';
              echo "<option value=\"$status\" $selected>$status</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-3">
          <label>Date From</label>
          <input type="date" name="start" class="form-control" value="<?= $_GET['start'] ?? '' ?>">
        </div>
        <div class="col-md-3">
          <label>Date To</label>
          <input type="date" name="end" class="form-control" value="<?= $_GET['end'] ?? '' ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
        </div>
      </form>

      <!-- Table -->
      <table id="parcelTable" class="table table-bordered align-middle table-striped">
        <thead>
          <tr>
            <th>Item #</th>
            <th>Tracking #</th>
            <th>Status</th>
            <th>Date Received</th>
            <th>Date Handed</th>
            <th>Color</th>
            <th>Courier</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['ItemNumber'] ?></td>
              <td><?= htmlspecialchars($row['TrackingNumber']) ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
              <td><?= $row['Date_received'] ?? '-' ?></td>
              <td><?= $row['Date_handed'] ?? '-' ?></td>
              <td><?= htmlspecialchars($row['parcel_colour']) ?></td>
              <td><?= htmlspecialchars($row['courier_name']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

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
  $('#parcelTable').DataTable({
    dom: 'Bfrtip',
    buttons: [
      { extend: 'excelHtml5', className: 'btn btn-success btn-sm', text: 'Export to Excel' },
      { extend: 'pdfHtml5', className: 'btn btn-danger btn-sm', text: 'Export to PDF', orientation: 'landscape', pageSize: 'A4' }
    ]
  });
});
</script>

</body>
</html>
