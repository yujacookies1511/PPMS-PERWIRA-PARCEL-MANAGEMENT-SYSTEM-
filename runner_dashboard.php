<?php
session_start();
$conn = new mysqli("localhost", "root", "", "ppms_database");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$runner = null;
$error = "";

// --- Runner Login ---
if (isset($_POST['login'])) {
    $runnerID = $_POST['runnerID'];
    $stmt = $conn->prepare("SELECT * FROM Runner WHERE RunnerID = ?");
    $stmt->bind_param("s", $runnerID);
    $stmt->execute();
    $runner = $stmt->get_result()->fetch_assoc();
    if ($runner) {
        $_SESSION['runner'] = $runner;
        header("Location: runner_dashboard.php");
        exit;
    } else {
        $error = "Runner not found.";
    }
}

// --- Accept Order ---
if (isset($_POST['accept_order'])) {
    $orderID = $_POST['orderID'];
    $runnerID = $_SESSION['runner']['RunnerID'];
    $acceptedTime = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("INSERT INTO RunnerJob (RunnerID, OrderID, Timestamp_accepted) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $runnerID, $orderID, $acceptedTime);
    $stmt->execute();

    $conn->query("UPDATE `Order` SET order_status = 'in_progress' WHERE OrderID = '$orderID'");

    header("Location: runner_dashboard.php");
    exit;
}

// --- Mark Order as Delivered ---
if (isset($_POST['update_status'])) {
    $orderID = $_POST['orderID'];
    $status = $_POST['status'];
    $runnerID = $_SESSION['runner']['RunnerID'];
    $deliveredTime = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("UPDATE `Order` SET order_status = ? WHERE OrderID = ?");
    $stmt->bind_param("ss", $status, $orderID);
    $stmt->execute();

    $stmt = $conn->prepare("SELECT TrackingNumber, Matric_number FROM `Order` WHERE OrderID = ?");
    $stmt->bind_param("s", $orderID);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if ($order) {
        $tracking = $order['TrackingNumber'];
        $matric = $order['Matric_number'];
        $stmt = $conn->prepare("UPDATE Parcel SET status = ?, Date_handed = CURDATE(), Matric_number = ? WHERE TrackingNumber = ?");
        $stmt->bind_param("sss", $status, $matric, $tracking);
        $stmt->execute();
    }

    $stmt = $conn->prepare("UPDATE RunnerJob SET Timestamp_delivered = ? WHERE RunnerID = ? AND OrderID = ?");
    $stmt->bind_param("sss", $deliveredTime, $runnerID, $orderID);
    $stmt->execute();

    header("Location: runner_dashboard.php");
    exit;
}

// --- Logout ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: runner_dashboard.php");
    exit;
}

// --- Fetch Data After Login ---
if (isset($_SESSION['runner'])) {
    $runner = $_SESSION['runner'];
    $runnerID = $runner['RunnerID'];

    // --- Available Jobs ---
    $availableJobs = $conn->query("
        SELECT o.OrderID, o.TrackingNumber, o.order_status,
               p.name_on_parcel,
               s.Matric_number, s.STU_name, s.STU_email, s.STU_phone, s.STU_Block, s.STU_housenumber
        FROM `Order` o
        JOIN Parcel p ON o.TrackingNumber = p.TrackingNumber
        JOIN Student s ON o.Matric_number = s.Matric_number
        WHERE o.order_status = 'pending'
    ")->fetch_all(MYSQLI_ASSOC);

    // --- My Deliveries ---
    $stmt = $conn->prepare("
        SELECT o.OrderID, o.order_status, p.TrackingNumber, p.name_on_parcel
        FROM RunnerJob rj
        JOIN `Order` o ON rj.OrderID = o.OrderID
        JOIN Parcel p ON o.TrackingNumber = p.TrackingNumber
        WHERE rj.RunnerID = ? AND o.order_status != 'Delivered'
    ");
    $stmt->bind_param("s", $runnerID);
    $stmt->execute();
    $myDeliveries = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // --- Job History ---
    $stmt = $conn->prepare("
        SELECT rj.JobID, rj.Timestamp_accepted, rj.Timestamp_delivered,
               o.OrderID, p.TrackingNumber, p.name_on_parcel
        FROM RunnerJob rj
        JOIN `Order` o ON rj.OrderID = o.OrderID
        JOIN Parcel p ON o.TrackingNumber = p.TrackingNumber
        WHERE rj.RunnerID = ?
        ORDER BY rj.Timestamp_accepted DESC
    ");
    $stmt->bind_param("s", $runnerID);
    $stmt->execute();
    $jobHistory = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Runner Dashboard</title>
    <link rel="stylesheet" href="Styles/student-portal.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- Header -->
  <div class="header-bar text-white text-center">
    <h4 class="mb-0">PERWIRA PARCEL MANAGEMENT SYSTEM</h4>
  </div>

 
<body class="bg-light">
<div class="container py-5">

<?php if (!$runner): ?>
  <!-- Login Form -->
    <!-- Main Content -->
  <div class="main-content container py-4">
    <!-- Back Button -->
    <div class="mb-4">
      <a href="welcome.html" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Welcome Page
      </a>
    </div>
  <div class="row justify-content-center">
    <div class="col-md-6 bg-white p-4 rounded shadow">
      <h3 class="mb-4">Runner Login</h3>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="post">
        <label class="form-label">Runner ID</label>
        <input type="text" name="runnerID" class="form-control mb-3" required>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </div>

<?php else: ?>
  <!-- Dashboard -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Hello, <?= htmlspecialchars($runner['runner_name']) ?></h2>
    <a href="?logout=1" class="btn btn-outline-secondary">Logout</a>
  </div>

  <!-- Available Jobs -->
  <div class="mb-5">
    <h4 class="text-primary mb-3">📋 Available Jobs</h4>
    <?php if (empty($availableJobs)): ?>
      <p class="text-muted">No available jobs at the moment.</p>
    <?php else: ?>
      <?php foreach ($availableJobs as $job): ?>
        <div class="bg-white border rounded p-3 mb-3 shadow-sm">
          <h5>Order ID: <?= $job['OrderID'] ?></h5>
          <p><strong>Tracking #:</strong> <?= htmlspecialchars($job['TrackingNumber']) ?></p>
          <p><strong>Parcel Name:</strong> <?= htmlspecialchars($job['name_on_parcel']) ?></p>

          <h6 class="text-success mt-3">Requester Info</h6>
          <p><strong>Matric No:</strong> <?= htmlspecialchars($job['Matric_number']) ?></p>
          <p><strong>Name:</strong> <?= htmlspecialchars($job['STU_name']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($job['STU_email']) ?></p>
          <?php
$rawPhone = $job['STU_phone'];
$cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone); // Remove symbols

if (str_starts_with($cleanPhone, '0')) {
    // Force Malaysian country code
    $cleanPhone = '60' . substr($cleanPhone, 1); // 017 → 6017
} elseif (!str_starts_with($cleanPhone, '60')) {
    $cleanPhone = '60' . $cleanPhone; // Ensure it starts with 60
}

// Compose the WhatsApp message
$message = "Hello, I'm your runner for Order ID: " . $job['OrderID'];
$whatsappLink = "https://wa.me/$cleanPhone?text=" . urlencode($message);
?>
<p><strong>Phone (WhatsApp):</strong>
  <a href="<?= $whatsappLink ?>" target="_blank" style="color: #25D366;">
    <?= htmlspecialchars($rawPhone) ?>
  </a>
</p>



          <p><strong>Block:</strong> <?= htmlspecialchars($job['STU_Block']) ?></p>
          <p><strong>House No:</strong> <?= htmlspecialchars($job['STU_housenumber']) ?></p>

          <form method="post" onsubmit="return confirm('Accept this job?');">
            <input type="hidden" name="orderID" value="<?= $job['OrderID'] ?>">
            <button type="submit" name="accept_order" class="btn btn-sm btn-success mt-2">Accept Job</button>
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- My Deliveries -->
  <div class="mb-5">
    <h4 class="text-success mb-3">🚚 My Deliveries</h4>
    <?php if (empty($myDeliveries)): ?>
      <p class="text-muted">No deliveries assigned.</p>
    <?php else: ?>
      <?php foreach ($myDeliveries as $delivery): ?>
        <form method="post" class="d-flex align-items-center mb-2 bg-white p-2 rounded shadow-sm">
          <input type="hidden" name="orderID" value="<?= $delivery['OrderID'] ?>">
          <input type="hidden" name="status" value="Delivered">
          <div class="me-auto">
            <?= htmlspecialchars($delivery['TrackingNumber']) ?> - <?= htmlspecialchars($delivery['name_on_parcel']) ?>
            <span class="badge bg-<?= $delivery['order_status'] == 'Delivered' ? 'success' : 'warning' ?>">
              <?= $delivery['order_status'] ?>
            </span>
          </div>
          <?php if ($delivery['order_status'] !== 'Delivered'): ?>
            <button type="submit" name="update_status" class="btn btn-sm btn-outline-success">Mark Delivered</button>
          <?php endif; ?>
        </form>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Job History -->
  <div>
    <h4 class="text-dark mb-3">📜 Delivery History</h4>
    <?php if (empty($jobHistory)): ?>
      <p class="text-muted">No delivery history found.</p>
    <?php else: ?>
      <table class="table table-bordered table-striped bg-white">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Tracking Number</th>
            <th>Parcel Name</th>
            <th>Accepted Time</th>
            <th>Delivered Time</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($jobHistory as $job): ?>
            <tr>
              <td><?= $job['OrderID'] ?></td>
              <td><?= $job['TrackingNumber'] ?></td>
              <td><?= htmlspecialchars($job['name_on_parcel']) ?></td>
              <td><?= $job['Timestamp_accepted'] ?></td>
              <td><?= $job['Timestamp_delivered'] ?? '-' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
<?php endif; ?>
</div>

<!-- Footer -->
  <div class="footer text-center">
    © 2025 PPMS | Developed by Group11 Database<br>
    Contact: ppms@gmail.com
  </div>
</body>
</html>
