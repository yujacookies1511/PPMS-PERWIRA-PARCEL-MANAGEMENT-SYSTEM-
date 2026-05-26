<?php
session_start();
require_once 'db.php';

// Access control
if (!isset($_SESSION["staff_ID"])) {
    header("Location: login-staff.php");
    exit;
}

$staffId = $_SESSION["staff_ID"];

// Fetch staff name
$stmt = $conn->prepare("SELECT StaffName FROM Staff WHERE StaffID = ?");
$stmt->bind_param("s", $staffId);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$staffName = strtoupper($staff["StaffName"] ?? 'UNKNOWN');

// Parcel statistics
$daily   = $conn->query("SELECT COUNT(*) AS count FROM Parcel WHERE DATE(Date_received) = CURDATE()")->fetch_assoc()["count"];
$monthly = $conn->query("SELECT COUNT(*) AS count FROM Parcel WHERE MONTH(Date_received) = MONTH(CURDATE()) AND YEAR(Date_received) = YEAR(CURDATE())")->fetch_assoc()["count"];
$yearly  = $conn->query("SELECT COUNT(*) AS count FROM Parcel WHERE YEAR(Date_received) = YEAR(CURDATE())")->fetch_assoc()["count"];

// Search functionality
if (!empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $stmt = $conn->prepare("
        SELECT P.*, C.courier_name 
        FROM Parcel P
        LEFT JOIN Courier C ON P.CourierID = C.CourierID
        WHERE P.TrackingNumber LIKE ?
        ORDER BY P.ItemNumber DESC
    ");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $parcels = $stmt->get_result();
} else {
    $parcels = $conn->query("
        SELECT P.*, C.courier_name 
        FROM Parcel P
        LEFT JOIN Courier C ON P.CourierID = C.CourierID
        ORDER BY P.ItemNumber DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Staff Dashboard | PPMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/dashboardStaff.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-white border-end p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="text-danger text-center fw-bold">PERWIRA</h4>
    <hr>
    <div class="text-center mb-4">
      <img src="image/user.png" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;" />
      <p class="fw-bold mt-2 mb-0">ID: <?= htmlspecialchars($staffId) ?></p>
      <p class="mb-0">Name: <?= htmlspecialchars($staffName) ?></p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="staff-dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a href="register-parcel.php" class="nav-link"><i class="fas fa-plus me-2"></i> Register Parcel</a></li>
      <li class="nav-item"><a href="search-parcel.php" class="nav-link"><i class="fas fa-search me-2"></i> Search Parcel</a></li>
      <li class="nav-item"><a href="edit-staff-profile.php" class="nav-link"><i class="fas fa-user-edit me-2"></i> Edit Profile</a></li>
      <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="text-danger fw-bold">Parcel Overview</h4>
      <form class="d-flex" method="GET">
        <input type="text" name="search" class="form-control me-2" placeholder="Search tracking number..." />
        <button class="btn btn-outline-danger" type="submit"><i class="fas fa-search"></i></button>
      </form>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-danger text-center">
          <div class="card-body">
            <h6>Today</h6>
            <h3><?= $daily ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-danger text-center">
          <div class="card-body">
            <h6>This Month</h6>
            <h3><?= $monthly ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-danger text-center">
          <div class="card-body">
            <h6>This Year</h6>
            <h3><?= $yearly ?></h3>
          </div>
        </div>
      </div>
    </div>

    <!-- Parcel Table -->
    <div class="card">
      <div class="card-header bg-danger text-white fw-bold">Parcel Records</div>
      <div class="card-body table-responsive">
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
                <td>
  <span class="badge 
    <?php
      switch ($row["status"]) {
        case "Pending": echo 'bg-secondary'; break;
        case "Ready for Pickup": echo 'bg-warning text-dark'; break;
        case "Overdue": echo 'bg-danger'; break;
        case "Delivered": echo 'bg-success'; break;
        case "In Store": echo 'bg-primary'; break;
        case "Missing": echo 'bg-dark'; break;
        default: echo 'bg-light text-dark'; break;
      }
    ?>">
                    <?= htmlspecialchars($row["status"]) ?>
                  </span>
                </td>
                <td><?= $row["Date_received"] ?? '-' ?></td>
                <td><?= $row["Date_handed"] ?? '-' ?></td>
                <td><?= htmlspecialchars($row["parcel_colour"]) ?></td>
                <td><?= htmlspecialchars($row["courier_name"] ?? '—') ?></td>
                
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
