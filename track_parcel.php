<?php
session_start();
require_once 'db.php';

$tracking = "";
$parcel = null;
$error = "";
$success = "";
$paymentDone = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking = trim($_POST['tracking_number']);

    // Search for parcel
    $stmt = $conn->prepare("SELECT * FROM Parcel WHERE TrackingNumber = ?");
    $stmt->bind_param("s", $tracking);
    $stmt->execute();
    $result = $stmt->get_result();
    $parcel = $result->fetch_assoc();

    if (!$parcel) {
        $error = "Parcel with this tracking number was not found.";
    } else {
        // Check payment status
        $stmt = $conn->prepare("SELECT * FROM Payment WHERE TrackingNumber = ?");
        $stmt->bind_param("s", $tracking);
        $stmt->execute();
        $payment = $stmt->get_result()->fetch_assoc();

        if ($payment && $payment['payment_status'] === 'Paid') {
            $paymentDone = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Parcel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="Styles/student-portal.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Header -->
<div class="header-bar text-white text-center">
  <h4 class="mb-0">PERWIRA PARCEL MANAGEMENT SYSTEM</h4>
</div>

<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="col-md-8">
    <div class="card shadow-sm option-card">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center red">
        <h4 class="mb-0"><i class="fas fa-search me-2"></i>Track Your Parcel</h4>
        <a href="student_portal.html" class="btn btn-light btn-sm">
          <i class="fas fa-arrow-left"></i> Back
        </a>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger fw-bold text-center"><?= $error ?></div>
        <?php elseif ($success): ?>
          <div class="alert alert-success fw-bold text-center"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" class="mb-4">
          <label for="tracking_number" class="form-label fw-semibold">Tracking Number</label>
          <div class="input-group">
            <input type="text" id="tracking_number" name="tracking_number" class="form-control" placeholder="e.g., UTHM123456" required value="<?= htmlspecialchars($tracking) ?>">
            <button type="submit" class="btn btn-outline-primary">Track</button>
          </div>
        </form>

        <?php if ($parcel): ?>
          <h5 class="fw-bold mb-3">Parcel Details</h5>
          <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Tracking Number:</strong> <?= htmlspecialchars($parcel['TrackingNumber']) ?></li>
            <li class="list-group-item"><strong>Name on Parcel:</strong> <?= htmlspecialchars($parcel['name_on_parcel']) ?></li>
            <li class="list-group-item"><strong>Status:</strong> <?= htmlspecialchars($parcel['status']) ?></li>
            <li class="list-group-item"><strong>Color:</strong> <?= htmlspecialchars($parcel['parcel_colour']) ?></li>
          </ul>

          <?php if (!$paymentDone): ?>
            <a href="make_payment.php?tracking=<?= urlencode($tracking) ?>" class="btn btn-danger w-100 fw-bold">
              <i class="fas fa-credit-card me-2"></i> Proceed to RM1.00 Payment
            </a>
          <?php else: ?>
            <div class="alert alert-info text-center">✅ Payment has been made for this parcel.</div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<div class="footer text-center">
  © 2025 PPMS | Developed by Group11 Database<br>
  Contact: ppms@gmail.com
</div>

</body>
</html>
