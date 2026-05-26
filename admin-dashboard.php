<?php
session_start();
require_once 'db.php';

// Access control
if (!isset($_SESSION["staff_ID"]) || strtolower($_SESSION['staff_role']) !== 'admin') {
    header("Location: login-staff.php");
    exit;
}

$staffId = $_SESSION["staff_ID"];

// Fetch admin info
$stmt = $conn->prepare("SELECT StaffName FROM Staff WHERE StaffID = ?");
$stmt->bind_param("s", $staffId);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$staffName = strtoupper($staff["StaffName"] ?? 'UNKNOWN');

// Fetch parcels
$parcels = $conn->query("
    SELECT P.*, C.courier_name 
    FROM Parcel P
    LEFT JOIN Courier C ON P.CourierID = C.CourierID
    ORDER BY P.ItemNumber DESC
");
$monthlyCounts = [];
for ($m = 1; $m <= 12; $m++) {
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS count 
        FROM Parcel 
        WHERE MONTH(Date_received) = ? AND YEAR(Date_received) = YEAR(CURDATE())
    ");
    $stmt->bind_param("i", $m);
    $stmt->execute();
    $result = $stmt->get_result();
    $monthlyCounts[] = (int)$result->fetch_assoc()['count'];
}
// Fetch parcel count by status
$statusCounts = [];
$statusLabels = [];

$statusResult = $conn->query("
    SELECT status, COUNT(*) AS count
    FROM Parcel
    GROUP BY status
");

while ($row = $statusResult->fetch_assoc()) {
    $statusLabels[] = $row['status'];
    $statusCounts[] = (int)$row['count'];
}



// Fetch staff
$staffList = $conn->query("SELECT StaffID, StaffName, role FROM Staff");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard | PPMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-white border-end p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="text-primary text-center fw-bold">PERWIRA</h4>
    <hr>
    <div class="text-center mb-4">
      <img src="image/user.png" class="rounded-circle shadow" style="width: 100px; height: 100px;" />
      <p class="fw-bold mt-2 mb-0">ID: <?= htmlspecialchars($staffId) ?></p>
      <p class="mb-0">Name: <?= htmlspecialchars($staffName) ?></p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="#dashboard" class="nav-link" data-bs-toggle="tab"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a href="#parcels" class="nav-link" data-bs-toggle="tab"><i class="fas fa-box me-2"></i> Parcel List</a></li>
      <li class="nav-item"><a href="#staff" class="nav-link" data-bs-toggle="tab"><i class="fas fa-users me-2"></i> Staff List</a></li>
      <li class="nav-item"><a href="edit-profile.php" class="nav-link"><i class="fas fa-user-edit me-2"></i> Edit Profile</a></li>
      <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4 tab-content">
    
    <!-- Dashboard Tab -->
<div class="tab-pane fade show active" id="dashboard">
  <div class="mb-4">
    <h4 class="text-primary fw-bold">Welcome back, <?= htmlspecialchars($_SESSION['staff_name']) ?>!</h4>
    <p class="text-muted">Monitor your monthly parcel traffic and manage system tasks efficiently.</p>
  </div>

  <!-- Chart -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      <h6 class="mb-0">Parcels Received Per Month (<?= date('Y') ?>)</h6>
    </div>
    <div class="card-body">
      <canvas id="parcelChart" height="100"></canvas>
    </div>
  </div>
  <!-- Parcel Status Chart (Compact Size) -->
<div class="card shadow-sm mb-4">
  <div class="card-header bg-secondary text-white">
    <h6 class="mb-0">Parcel Count by Status</h6>
  </div>
  <div class="card-body d-flex justify-content-center">
    <div style="max-width: 260px;">
      <canvas id="statusChart"></canvas>
    </div>
  </div>
</div>



  <!-- Quick Actions -->
  <div class="row g-3">
    <div class="col-md-4">
      <a href="listparcels.php" class="text-decoration-none">
        <div class="card text-center bg-light border-0 shadow-sm p-3">
          <i class="fas fa-box text-primary fa-2x mb-2"></i>
          <h6 class="fw-bold">View Parcel List</h6>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="liststaff.php" class="text-decoration-none">
        <div class="card text-center bg-light border-0 shadow-sm p-3">
          <i class="fas fa-users text-primary fa-2x mb-2"></i>
          <h6 class="fw-bold">View Staff List</h6>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="edit-profile.php" class="text-decoration-none">
        <div class="card text-center bg-light border-0 shadow-sm p-3">
          <i class="fas fa-user-cog text-primary fa-2x mb-2"></i>
          <h6 class="fw-bold">Edit Profile</h6>
        </div>
      </a>
    </div>
  </div>
</div>



    <!-- Parcels Tab -->
    <div class="tab-pane fade" id="parcels">
      <h4 class="text-primary fw-bold mb-3">Parcel List</h4>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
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
            <?php while ($row = $parcels->fetch_assoc()): ?>
              <tr>
                <td><?= $row["ItemNumber"] ?></td>
                <td><?= htmlspecialchars($row["TrackingNumber"]) ?></td>
                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row["status"]) ?></span></td>
                <td><?= $row["Date_received"] ?? '-' ?></td>
                <td><?= $row["Date_handed"] ?? '-' ?></td>
                <td><?= htmlspecialchars($row["parcel_colour"]) ?></td>
                <td><?= htmlspecialchars($row["courier_name"] ?? '-') ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Staff Tab -->
    <div class="tab-pane fade" id="staff">
      <h4 class="text-primary fw-bold mb-3">Staff List</h4>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>Staff ID</th>
              <th>Name</th>
              <th>Role</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($s = $staffList->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($s["StaffID"]) ?></td>
                <td><?= htmlspecialchars($s["StaffName"]) ?></td>
                <td><span class="badge <?= $s['role'] === 'admin' ? 'bg-primary' : 'bg-secondary' ?>"><?= htmlspecialchars($s["role"]) ?></span></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('parcelChart').getContext('2d');
const parcelChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    datasets: [{
      label: 'Parcels Received',
      data: <?= json_encode($monthlyCounts) ?>,
      backgroundColor: 'rgba(13, 110, 253, 0.7)',
      borderColor: 'rgba(13, 110, 253, 1)',
      borderWidth: 1
    }]
  },
  options: {
    scales: {
      y: {
        beginAtZero: true,
        title: {
          display: true,
          text: 'Number of Parcels'
        }
      }
    }
  }
});
</script>
<script>
const ctxStatus = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(ctxStatus, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($statusLabels) ?>,
    datasets: [{
      label: 'Parcel Status',
      data: <?= json_encode($statusCounts) ?>,
      backgroundColor: [
        '#0d6efd', // blue
        '#198754', // green
        '#ffc107', // yellow
        '#dc3545', // red
        '#6f42c1', // purple
        '#0dcaf0'  // cyan
      ],
      borderColor: '#fff',
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          boxWidth: 14
        }
      }
    }
  }
});
</script>


</body>
</html>
