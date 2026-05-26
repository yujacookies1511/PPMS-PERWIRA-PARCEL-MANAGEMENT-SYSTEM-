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

// Fetch couriers for dropdown
$couriers = $conn->query("SELECT CourierID, courier_name FROM Courier");

// Register Parcel Logic
$success = "";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking = trim($_POST['tracking_number']);
    $color = trim($_POST['parcel_colour']);
    $status = trim($_POST['status']);
    $dateReceived = trim($_POST['date_received']);
    $name = trim($_POST['name_on_parcel']);
    $courierID = trim($_POST['courier_id']);

    if ($tracking && $color && $status && $dateReceived && $name && $courierID) {
        // Insert parcel without item number
        $stmt = $conn->prepare("INSERT INTO Parcel (TrackingNumber, parcel_colour, status, Date_received, name_on_parcel, CourierID)
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $tracking, $color, $status, $dateReceived, $name, $courierID);

        if ($stmt->execute()) {
          // Log into LogParcelRegister
          $logID = uniqid("LOG");
          $log = $conn->prepare("INSERT INTO LogParcelRegister (logID, TrackingNumber, StaffID) VALUES (?, ?, ?)");
          $log->bind_param("sss", $logID, $tracking, $staffID);
          $log->execute();


            $success = "✅ Parcel registered and staff log saved.";
        } else {
            $error = "❌ Database error: " . $stmt->error;
        }
    } else {
        $error = "⚠️ All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PPMS | Register Parcel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    .sidebar-toggle {
      cursor: pointer;
    }
  </style>
</head>
<body>
<div class="d-flex">
  <!-- Sidebar -->
  <div id="sidebar" class="bg-white border-end p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="text-danger text-center fw-bold">PERWIRA</h4>
    <hr>
    <div class="text-center mb-4">
      <img src="image/user.png" alt="Staff Avatar" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
      <p class="fw-bold mt-2 mb-0">ID: <?= htmlspecialchars($staffID) ?></p>
      <p class="mb-0">Name: <?= htmlspecialchars($staffName) ?></p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="staff-dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a href="register-parcel.php" class="nav-link"><i class="fas fa-plus me-2"></i> Register Parcel</a></li>
      <li class="nav-item"><a href="search-parcel.php" class="nav-link"><i class="fas fa-search me-2"></i> Search Parcel</a></li>
      <li class="nav-item"><a href="edit-staff-profile.php" class="nav-link"><i class="fas fa-user-edit me-2"></i> Edit Profile</a></li>
      <li class="nav-item mt-3"><a href="logout-staff.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <button class="btn btn-sm btn-outline-secondary sidebar-toggle mb-3" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Toggle Menu</button>
    <h3 class="text-danger fw-bold">Register Parcel</h3>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Tracking Number</label>
        <input type="text" name="tracking_number" class="form-control" required />
      </div>

      <div class="col-md-6">
        <label class="form-label">Parcel Colour</label>
        <select name="parcel_colour" class="form-select" required>
          <option value="">-- Select Colour --</option>
          <option value="Red">Red</option>
          <option value="Blue">Blue</option>
          <option value="Green">Green</option>
          <option value="Yellow">Yellow</option>
          <option value="Black">Black</option>
          <option value="White">White</option>
          <option value="Others">Others</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="Pending">Pending</option>
          <option value="In store">In store</option>
          <option value="Ready for Pickup">Ready for Pickup</option>
          <option value="Delivered">Delivered</option>
          <option value="Missing">Missing</option>
          <option value="Overdue">Overdue</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Date Received</label>
        <input type="date" name="date_received" class="form-control" required />
      </div>

      <div class="col-md-6">
        <label class="form-label">Name on Parcel</label>
        <input type="text" name="name_on_parcel" class="form-control" required />
      </div>

      <div class="col-md-6">
        <label class="form-label">Courier</label>
        <select name="courier_id" class="form-select" required>
          <option value="">-- Select Courier --</option>
          <?php while ($row = $couriers->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($row['CourierID']) ?>">
              <?= htmlspecialchars($row['courier_name']) ?> (<?= htmlspecialchars($row['CourierID']) ?>)
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-danger">Register Parcel</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('d-none');
}
</script>
</body>
</html>
