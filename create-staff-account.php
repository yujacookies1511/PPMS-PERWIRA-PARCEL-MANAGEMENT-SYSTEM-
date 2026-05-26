<?php
require_once 'db.php';
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $staffID = trim($_POST['staff_ID']);
    $staffName = trim($_POST['staff_name']);
    $phone = trim($_POST['phone_number']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['staff_role']);

    if (empty($staffID) || empty($staffName) || empty($email) || empty($password) || empty($role)) {
        $error = "Please fill in all required fields.";
    } else {
        $check = $conn->prepare("SELECT StaffID FROM Staff WHERE StaffID = ?");
        $check->bind_param("s", $staffID);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Staff ID already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO Staff (StaffID, StaffName, password, role, S_phone, S_email)
                                    VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $staffID, $staffName, $hashedPassword, $role, $phone, $email);

            if ($stmt->execute()) {
                $success = "Account created successfully!";
            } else {
                $error = "Database error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>PPMS | Create Staff Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/create-staff-account.css" />
</head>
<body>

<div class="header-bar d-flex align-items-center justify-content-between px-4">
  <img src="image/kklk.png" alt="KKLK Logo" class="header-logo" />
  <h4 class="mb-0 text-white text-center flex-grow-1">PERWIRA PARCEL<br>MANAGEMENT SYSTEM</h4>
  <img src="image/logo-uthm.png" alt="UTHM Logo" class="uthm-logo" />
</div>

<div class="login-container">
  <div class="login-box shadow p-4">
    <h3 class="text-center mb-4 fw-bold text-dark">Create Staff Account</h3>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Staff ID</label>
        <input type="text" name="staff_ID" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="staff_name" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone_number" class="form-control" />
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="staff_role" class="form-select" required>
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <button type="submit" class="btn btn-role w-100">Register</button>
    </form>

    <div class="text-center mt-3">
      <a href="login-staff.php" class="text-muted small">← Back to Login</a>
    </div>
  </div>
</div>

<footer class="footer text-center text-white py-3">
  <small>© 2025 PPMS | Developed by Group11 Database</small><br/>
  <small>Contact: ppms@gmail.com</small>
</footer>

</body>
</html>
