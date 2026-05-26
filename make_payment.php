<?php
session_start();
require_once 'db.php';

$success = "";
$error = "";
$tracking = $_GET['tracking'] ?? null;

if (!$tracking) {
    $error = "Tracking number not provided.";
} else {
    // Retrieve parcel by tracking number
    $stmt = $conn->prepare("SELECT * FROM Parcel WHERE TrackingNumber = ?");
    $stmt->bind_param("s", $tracking);
    $stmt->execute();
    $parcel = $stmt->get_result()->fetch_assoc();

    if (!$parcel) {
        $error = "Parcel not found.";
    } else {
        // Check if payment already made
        $stmt = $conn->prepare("SELECT * FROM Payment WHERE TrackingNumber = ? AND payment_status = 'Paid'");
        $stmt->bind_param("s", $tracking);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();

        if ($existing) {
            $success = "Payment already completed.";
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Setup payment details
            $paymentID = uniqid("PAY");
            $amount = 1.00;
            $status = 'Paid';
            $timestamp = date("Y-m-d H:i:s");

            $targetDir = "uploads/";
            $proofFile = $_FILES["proof_file"]["name"] ?? '';
            $proofTmp = $_FILES["proof_file"]["tmp_name"] ?? '';
            $proofPath = $targetDir . basename($proofFile);

            $matric = $parcel['Matric_number'] ?? null;

            if ($proofFile && move_uploaded_file($proofTmp, $proofPath)) {
                // Insert payment record
                $insert = $conn->prepare("
                    INSERT INTO Payment (paymentID, payment_status, total_amount, Timestamp_payment, TrackingNumber, proof_filename, Matric_number)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $insert->bind_param("ssdssss", $paymentID, $status, $amount, $timestamp, $tracking, $proofFile, $matric);

                if ($insert->execute()) {
                    $success = "Payment successful for tracking number $tracking.";
                    $showModal = true;
                } else {
                    $error = "Payment failed. Please try again.";
                }

            } else {
                $error = "Failed to upload proof of payment.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Make Payment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="Styles/student_portal.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Bootstrap JS Bundle (required for modal to work) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<!-- Header -->
<div class="header-bar text-white text-center">
  <h4 class="mb-0">PERWIRA PARCEL MANAGEMENT SYSTEM</h4>
</div>

<!-- Main Container -->
<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="col-md-6">
    <div class="card shadow-sm option-card">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Make Payment</h5>
      </div>
      <div class="card-body">

        <?php if ($error): ?>
          <div class="alert alert-danger text-center fw-bold"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
          <div class="alert alert-success text-center fw-bold"><?= htmlspecialchars($success) ?></div>
        <?php else: ?>
          <p class="fw-semibold">Tracking Number: <span class="text-primary fw-bold"><?= htmlspecialchars($tracking) ?></span></p>
          <p class="fw-semibold">Matric Number: <span class="text-dark"><?= htmlspecialchars($parcel['Matric_number'] ?? '-') ?></span></p>
          <p>Amount to pay: <strong>RM1.00</strong></p>

          <div class="text-center mb-3">
            <img src="image/QR-sample.jpg" alt="QR Code" class="img-fluid" style="max-width: 200px;">
            <p class="mt-2 text-muted">Scan to pay</p>
          </div>

          <form method="post" enctype="multipart/form-data">
            <p class="fw-semibold">Upload Proof of Payment (Image/PDF):</p>
            <input type="file" name="proof_file" class="form-control mb-3" accept="image/*,.pdf" required>

            <button type="submit" class="btn btn-danger w-100 fw-bold">
              <i class="fas fa-check-circle me-2"></i> Confirm Payment
            </button>
            <a href="track_parcel.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
          </form>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

<?php if (!empty($showModal)): ?>
<!-- Bootstrap Modal -->
<div class="modal fade" id="paymentSuccessModal" tabindex="-1" aria-labelledby="paymentSuccessLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-success">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="paymentSuccessLabel">Payment Successful</h5>
      </div>
      <div class="modal-body text-center">
        <?= htmlspecialchars($success) ?>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-success" id="redirectButton">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
  // Show modal on page load
  window.addEventListener('DOMContentLoaded', function () {
    var modal = new bootstrap.Modal(document.getElementById('paymentSuccessModal'));
    modal.show();

    document.getElementById('redirectButton').addEventListener('click', function () {
      window.location.href = 'track_parcel.php';
    });
  });
</script>
<?php endif; ?>

<!-- Footer -->
<div class="footer text-center">
  © 2025 PPMS | Developed by Group11 Database<br>
  Contact: ppms@gmail.com
</div>

</body>
</html>
