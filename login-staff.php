<?php
session_start();
require_once 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $staffID = trim($_POST['staff_ID']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM Staff WHERE StaffID = ?");
    $stmt->bind_param("s", $staffID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $staff = $result->fetch_assoc();
        if (password_verify($password, $staff['password'])) {
            $_SESSION['staff_ID'] = $staff['StaffID'];
            $_SESSION['staff_name'] = $staff['StaffName'];
            $_SESSION['staff_role'] = $staff['role'];

            // Redirect based on role
            if (strtolower($staff['role']) === 'admin') {
                header("Location: admin-dashboard.php");
            } else {
                header("Location: staff-dashboard.php");
            }
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Staff ID not found.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>PPMS | Staff Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/loginStaff.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

<div class="header-bar d-flex align-items-center justify-content-between px-4">
  <img src="image/kklk.png" alt="KKLK Logo" class="header-logo" />
  <h4 class="mb-0 text-white text-center flex-grow-1">PERWIRA PARCEL<br>MANAGEMENT SYSTEM</h4>
  <img src="image/logo-uthm.png" alt="UTHM Logo" class="uthm-logo" />
</div>

<div class="login-container">
  <div class="login-box shadow p-4">
    <h3 class="text-center mb-4 fw-bold text-dark">Staff Login</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Staff ID</label>
        <input type="text" name="staff_ID" class="form-control" required />
      </div>

      <div class="mb-3 position-relative">
        <label class="form-label">Password</label>
        <div class="input-group">
          <input type="password" name="password" class="form-control" required id="password" />
          <span class="input-group-text" onclick="togglePassword()">
            <i class="fas fa-eye" id="toggleIcon"></i>
          </span>
        </div>
      </div>

      <div class="d-flex justify-content-between mb-3">
        <a href="forgot-staff-password.php" class="small text-muted">Forgot password?</a>
        <a href="create-staff-account.php" class="small text-muted">Create account</a>
      </div>

      <div class="d-grid mb-3">
        <button type="submit" class="btn btn-role">Login</button>
      </div>

      <div class="text-center">
        <a href="welcome.html" class="text-muted small"><i class="fas fa-arrow-left me-1"></i>Back to Welcome</a>
      </div>
    </form>
  </div>
</div>

<footer class="footer text-center text-white py-3">
  <small>© 2025 PPMS | Developed by Group11 Database</small><br />
  <small>Contact: ppms@gmail.com</small>
</footer>

<script>
function togglePassword() {
  const pass = document.getElementById('password');
  const icon = document.getElementById('toggleIcon');
  if (pass.type === 'password') {
    pass.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    pass.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  }
}
</script>

</body>
</html>
