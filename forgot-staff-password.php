<?php
require_once 'db.php';
$step = 1;
$error = "";
$success = "";

// Step 1: Verify identity
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['verify'])) {
    $staffID = trim($_POST['staff_ID']);
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT StaffID FROM Staff WHERE StaffID = ? AND S_email = ?");
    $stmt->bind_param("ss", $staffID, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $step = 2; // Move to password reset
    } else {
        $error = "No matching Staff ID and email found.";
    }
    $stmt->close();
}

// Step 2: Reset password
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['reset'])) {
    $staffID = trim($_POST['staff_ID']);
    $newPass = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    if ($newPass !== $confirm) {
        $error = "Passwords do not match.";
        $step = 2;
    } else {
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE Staff SET password = ? WHERE StaffID = ?");
        $stmt->bind_param("ss", $hashed, $staffID);

        if ($stmt->execute()) {
            $success = "Password reset successfully. You can now log in.";
            $step = 3;
        } else {
            $error = "Error resetting password.";
            $step = 2;
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>PPMS | Forgot Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/loginStaff.css" />
</head>
<body>

<div class="header-bar d-flex align-items-center justify-content-between px-4">
  <img src="image/kklk.png" alt="KKLK Logo" class="header-logo" />
  <h4 class="mb-0 text-white text-center flex-grow-1">PERWIRA PARCEL<br>MANAGEMENT SYSTEM</h4>
  <img src="image/logo-uthm.png" alt="UTHM Logo" class="uthm-logo" />
</div>

<div class="login-container">
  <div class="login-box shadow p-4">
    <h3 class="text-center mb-4 fw-bold text-dark">Forgot Password</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($step === 1): ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Staff ID</label>
        <input type="text" name="staff_ID" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required />
      </div>

      <button type="submit" name="verify" class="btn btn-role w-100">Verify</button>
    </form>

    <?php elseif ($step === 2): ?>
    <form method="POST">
      <input type="hidden" name="staff_ID" value="<?= htmlspecialchars($_POST['staff_ID']) ?>" />
      <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="new_password" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required />
      </div>

      <button type="submit" name="reset" class="btn btn-role w-100">Reset Password</button>
    </form>

    <?php elseif ($step === 3): ?>
      <div class="text-center">
        <a href="login-staff.php" class="btn btn-role mt-3">Go to Login</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<footer class="footer text-center text-white py-3">
  <small>© 2025 PPMS | Developed by Group11 Database</small><br />
  <small>Contact: ppms@gmail.com</small>
</footer>

</body>
</html>
