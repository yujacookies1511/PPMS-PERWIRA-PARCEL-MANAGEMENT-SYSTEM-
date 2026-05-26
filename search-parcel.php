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

$searchTerm = '';
$filterStatus = '';
$filterCourier = '';
$parcels = [];

$courierOptions = $conn->query("SELECT CourierID, courier_name FROM Courier");

$updateMessage = "";

if (isset($_GET['delete'])) {
    $itemToDelete = intval($_GET['delete']);

    // Get the tracking number associated with this parcel
    $stmt = $conn->prepare("SELECT TrackingNumber FROM Parcel WHERE ItemNumber = ?");
    $stmt->bind_param("i", $itemToDelete);
    $stmt->execute();
    $result = $stmt->get_result();
    $parcel = $result->fetch_assoc();

    if ($parcel) {
        $trackingNumber = $parcel['TrackingNumber'];

        // Delete from the payment table first, where the foreign key constraint exists
        $stmtDeletePayment = $conn->prepare("DELETE FROM payment WHERE TrackingNumber = ?");
        $stmtDeletePayment->bind_param("s", $trackingNumber);
        $stmtDeletePayment->execute();

        // Delete from the logparcelregister table
        $stmtDeleteLogParcelRegister = $conn->prepare("DELETE FROM logparcelregister WHERE TrackingNumber = ?");
        $stmtDeleteLogParcelRegister->bind_param("s", $trackingNumber);
        $stmtDeleteLogParcelRegister->execute();

        // Delete from the runnerjob table next
        $stmtDeleteRunnerJob = $conn->prepare("DELETE FROM runnerjob WHERE OrderID IN (SELECT OrderID FROM `order` WHERE TrackingNumber = ?)");
        $stmtDeleteRunnerJob->bind_param("s", $trackingNumber);
        $stmtDeleteRunnerJob->execute();

        // Delete from the order table
        $stmtDeleteOrder = $conn->prepare("DELETE FROM `order` WHERE TrackingNumber = ?");
        $stmtDeleteOrder->bind_param("s", $trackingNumber);
        $stmtDeleteOrder->execute();

        // Finally, delete the parcel from the Parcel table
        $stmtDeleteParcel = $conn->prepare("DELETE FROM Parcel WHERE ItemNumber = ?");
        $stmtDeleteParcel->bind_param("i", $itemToDelete);
        $stmtDeleteParcel->execute();
    }

    header("Location: search-parcel.php");
    exit();
}

if (isset($_POST['update_status'])) {
    $itemToUpdate = $_POST['item_number'];
    $newStatus = $_POST['new_status'];

    if ($newStatus === 'Delivered') {
        $stmt = $conn->prepare("UPDATE Parcel SET status = ?, Date_handed = CURDATE() WHERE ItemNumber = ?");
    } else {
        $stmt = $conn->prepare("UPDATE Parcel SET status = ? WHERE ItemNumber = ?");
    }

    $stmt->bind_param("si", $newStatus, $itemToUpdate);
    if ($stmt->execute()) {
        $updateMessage = "Status updated successfully.";
    } else {
        $updateMessage = "Failed to update status.";
    }
}

$where = "1";
$params = [];
$types = "";

if (!empty($_GET['search'])) {
    $searchTerm = trim($_GET['search']);
    $where .= " AND (P.TrackingNumber LIKE ? OR P.name_on_parcel LIKE ?)";
    $params[] = "%$searchTerm%";
    $params[] = "%$searchTerm%";
    $types .= "ss";
}

if (!empty($_GET['status'])) {
    $filterStatus = $_GET['status'];
    $where .= " AND P.status = ?";
    $params[] = $filterStatus;
    $types .= "s";
}

if (!empty($_GET['courier'])) {
    $filterCourier = $_GET['courier'];
    $where .= " AND P.CourierID = ?";
    $params[] = $filterCourier;
    $types .= "s";
}

if (!empty($_GET['date_from']) && !empty($_GET['date_to'])) {
    $filterDateFrom = $_GET['date_from'];
    $filterDateTo = $_GET['date_to'];
    $where .= " AND P.Date_received BETWEEN ? AND ?";
    $params[] = $filterDateFrom;
    $params[] = $filterDateTo;
    $types .= "ss";
}

$query = "SELECT P.*, C.courier_name FROM Parcel P LEFT JOIN Courier C ON P.CourierID = C.CourierID WHERE $where ORDER BY P.ItemNumber DESC";
$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$parcels = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PPMS | Search Parcel</title>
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
      <img src="image/user.png" alt="Staff Avatar" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
      <p class="fw-bold mt-2 mb-0">ID: <?= htmlspecialchars($staffID) ?></p>
      <p class="mb-0">Name: <?= htmlspecialchars($staffName) ?></p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="staff-dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a href="register-parcel.php" class="nav-link"><i class="fas fa-plus me-2"></i> Register Parcel</a></li>
      <li class="nav-item"><a href="search-parcel.php" class="nav-link active"><i class="fas fa-search me-2"></i> Search Parcel</a></li>
      <li class="nav-item"><a href="edit-staff-profile.php" class="nav-link"><i class="fas fa-user-edit me-2"></i> Edit Profile</a></li>
      <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <button class="btn btn-sm btn-outline-secondary mb-3" onclick="document.getElementById('sidebar').classList.toggle('d-none')">
      <i class="fas fa-bars"></i> Toggle Menu
    </button>
    <h3 class="text-danger fw-bold">Search Parcel</h3>

    <?php if (!empty($updateMessage)): ?>
      <div class="alert alert-info"><?= $updateMessage ?></div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Tracking number or name" value="<?= htmlspecialchars($searchTerm) ?>" />
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">All Status</option>
          <?php foreach (['Pending', 'Ready for Pickup', 'Overdue', 'Delivered', 'In Store', 'Missing'] as $status): ?>
            <option value="<?= $status ?>" <?= $filterStatus === $status ? 'selected' : '' ?>><?= $status ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="courier" class="form-select">
          <option value="">All Couriers</option>
          <?php while ($row = $courierOptions->fetch_assoc()): ?>
            <option value="<?= $row['CourierID'] ?>" <?= $filterCourier === $row['CourierID'] ? 'selected' : '' ?>><?= $row['courier_name'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>" placeholder="From" />
      </div>
      <div class="col-md-3">
        <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>" placeholder="To" />
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-danger w-100">Filter</button>
      </div>
    </form>

    <!-- Results Table -->
    <?php if ($parcels && $parcels->num_rows > 0): ?>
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
              <th>Receiver</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $parcels->fetch_assoc()): ?>
              <tr>
                <td><?= $row['ItemNumber'] ?></td>
                <td><?= htmlspecialchars($row['TrackingNumber']) ?></td>
                <td>
                  <form method="POST" class="d-flex">
                    <input type="hidden" name="item_number" value="<?= $row['ItemNumber'] ?>">
                    <select name="new_status" class="form-select form-select-sm me-2">
                      <?php foreach (['Pending', 'Ready for Pickup', 'Overdue', 'Delivered', 'In Store', 'Missing'] as $status): ?>
                        <option value="<?= $status ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                  </form>
                </td>
                <td><?= $row['Date_received'] ?? '-' ?></td>
                <td><?= $row['Date_handed'] ?? '-' ?></td>
                <td><?= htmlspecialchars($row['parcel_colour']) ?></td>
                <td><?= htmlspecialchars($row['courier_name']) ?></td>
                <td><?= htmlspecialchars($row['name_on_parcel']) ?></td>
                <td class="d-flex flex-column gap-1">
                  <a href="checkout-parcel.php?item=<?= $row['ItemNumber'] ?>" class="btn btn-sm btn-success">Confirm Pickup</a>
                  <a href="?delete=<?= $row['ItemNumber'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-warning">No parcels found.</div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
