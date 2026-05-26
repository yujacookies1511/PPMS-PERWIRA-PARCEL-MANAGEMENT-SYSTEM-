<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID']) || strtolower($_SESSION['staff_role']) !== 'admin') {
    header("Location: login-staff.php");
    exit;
}

$staffId = $_SESSION['staff_ID'];
$success = "";
$error = "";

// Fetch current staff data
$stmt = $conn->prepare("SELECT StaffName, S_email, S_phone FROM Staff WHERE StaffID = ?");
$stmt->bind_param("s", $staffId);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

$currentName = $staff['StaffName'] ?? '';
$currentEmail = $staff['S_email'] ?? '';
$currentPhone = $staff['S_phone'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['name']);
    $newEmail = trim($_POST['email']);
    $newPhone = trim($_POST['phone']);

    if ($newName === '' || $newEmail === '') {
        $error = "Name and Email cannot be empty.";
    } else {
        $stmt = $conn->prepare("UPDATE Staff SET StaffName = ?, S_email = ?, S_phone = ? WHERE StaffID = ?");
        $stmt->bind_param("ssss", $newName, $newEmail, $newPhone, $staffId);

        if ($stmt->execute()) {
            $_SESSION['staff_name'] = $newName;
            $success = "Profile updated successfully.";
        } else {
            $error = "Update failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Admin Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Edit Profile (Admin)</h5>
    </div>
    <div class="card-body">
      <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Staff ID</label>
          <input type="text" class="form-control" value="<?= htmlspecialchars($staffId) ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($currentName) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($currentEmail) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($currentPhone) ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
        <a href="admin-dashboard.php" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
