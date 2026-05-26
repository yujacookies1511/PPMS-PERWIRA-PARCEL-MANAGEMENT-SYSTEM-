<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID'])) {
    header("Location: login-staff.php");
    exit();
}

$staffID = $_SESSION['staff_ID'];
$stmt = $conn->prepare("SELECT StaffName FROM Staff WHERE StaffID = ?");
$stmt->bind_param("s", $staffID);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$staffName = strtoupper($staff["StaffName"] ?? 'UNKNOWN');

// Logs
$registerLogs = $conn->query("SELECT RU.TrackingNumber, RU.StaffID, S.StaffName FROM RegisterUpdate RU LEFT JOIN Staff S ON RU.StaffID = S.StaffID");

$pickupLogs = $conn->query("SELECT P.TrackingNumber, P.name_on_parcel AS Matric_number, ST.STU_phone, P.Date_handed FROM Parcel P LEFT JOIN Student ST ON P.name_on_parcel = ST.Matric_number WHERE P.Date_handed IS NOT NULL");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PPMS | Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div id="sidebar" class="bg-white border-end p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="text-danger text-center fw-bold">PERWIRA</h4>
    <hr>
    <div class="text-center mb-4">
      <img src="image/avatar.png" alt="Staff Avatar" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
      <p class="fw-bold mt-2 mb-0">ID: <?= htmlspecialchars($staffID) ?></p>
      <p class="mb-0">Name: <?= htmlspecialchars($staffName) ?></p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="staff-dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a href="register-parcel.php" class="nav-link"><i class="fas fa-plus me-2"></i> Register Parcel</a></li>
      <li class="nav-item"><a href="search-parcel.php" class="nav-link"><i class="fas fa-search me-2"></i> Search Parcel</a></li>
      <li class="nav-item"><a href="edit-staff-profile.php" class="nav-link"><i class="fas fa-user-edit me-2"></i> Edit Profile</a></li>
      <li class="nav-item"><a href="reports.php" class="nav-link active"><i class="fas fa-chart-bar me-2"></i> Reports</a></li>
      <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <h3 class="text-danger fw-bold mb-4">Reports</h3>

    <!-- Register Log -->
    <div class="card mb-4">
      <div class="card-header bg-danger text-white fw-bold">Parcel Registration Log</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Tracking Number</th>
              <th>Registered By</th>
              <th>Staff ID</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $registerLogs->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['TrackingNumber']) ?></td>
                <td><?= htmlspecialchars($row['StaffName']) ?></td>
                <td><?= htmlspecialchars($row['StaffID']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pickup Log -->
    <div class="card mb-4">
      <div class="card-header bg-success text-white fw-bold">Parcel Pickup Log</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Tracking Number</th>
              <th>Picked Up By (Matric #)</th>
              <th>Phone</th>
              <th>Date Handed</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $pickupLogs->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['TrackingNumber']) ?></td>
                <td><?= htmlspecialchars($row['Matric_number']) ?></td>
                <td><?= htmlspecialchars($row['STU_phone']) ?></td>
                <td><?= htmlspecialchars($row['Date_handed']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
</body>
</html>
