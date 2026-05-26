<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID'])) {
    header("Location: login-staff.php");
    exit();
}

$staffID = $_SESSION['staff_ID'];
$staffStmt = $conn->prepare("SELECT StaffName FROM Staff WHERE StaffID = ?");
$staffStmt->bind_param("s", $staffID);
$staffStmt->execute();
$staff = $staffStmt->get_result()->fetch_assoc();
$staffName = strtoupper($staff['StaffName'] ?? 'UNKNOWN');

$parcelID = $_GET['item'] ?? null;
$error = "";
$success = "";

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric_number']);
    $name = trim($_POST['student_name']);
    $email = trim($_POST['student_email']);
    $block = trim($_POST['student_block']);
    $phone = trim($_POST['student_phone'] ?? '');
    $house = trim($_POST['student_house'] ?? '');
    $parcelID = $_POST['item_number'];

    // Insert or update student record
    $checkStmt = $conn->prepare("SELECT * FROM Student WHERE Matric_number = ?");
    $checkStmt->bind_param("s", $matric);
    $checkStmt->execute();
    $student = $checkStmt->get_result()->fetch_assoc();

    if (!$student) {
        $insertStudent = $conn->prepare("INSERT INTO Student (Matric_number, STU_name, STU_email, STU_phone, STU_Block, STU_housenumber) VALUES (?, ?, ?, ?, ?, ?)");
        $insertStudent->bind_param("ssssss", $matric, $name, $email, $phone, $block, $house);
        $insertStudent->execute();
    } else {
        $updateStudent = $conn->prepare("UPDATE Student SET STU_name = ?, STU_email = ?, STU_phone = ?, STU_Block = ?, STU_housenumber = ? WHERE Matric_number = ?");
        $updateStudent->bind_param("ssssss", $name, $email, $phone, $block, $house, $matric);
        $updateStudent->execute();
    }

    // Update parcel with delivery info
    $updateParcel = $conn->prepare("UPDATE Parcel SET status = 'Delivered', Date_handed = CURDATE(), Matric_number = ? WHERE ItemNumber = ?");
    $updateParcel->bind_param("si", $matric, $parcelID);

    if ($updateParcel->execute()) {
        echo "<script>alert('Parcel marked as Delivered and student info saved.'); window.location.href='staff-dashboard.php';</script>";
        exit();
    } else {
        $error = "Failed to update parcel status.";
    }
}

// Load parcel details
$parcel = null;
if ($parcelID) {
    $parcelStmt = $conn->prepare("SELECT P.*, C.courier_name FROM Parcel P LEFT JOIN Courier C ON P.CourierID = C.CourierID WHERE P.ItemNumber = ?");
    $parcelStmt->bind_param("i", $parcelID);
    $parcelStmt->execute();
    $parcel = $parcelStmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout Parcel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h3 class="text-danger fw-bold mb-4">📦 Confirm Parcel Pickup</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($parcel): ?>
        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Tracking Number:</strong> <?= htmlspecialchars($parcel['TrackingNumber']) ?></p>
                <p><strong>Name on Parcel:</strong> <?= htmlspecialchars($parcel['name_on_parcel']) ?></p>
                <p><strong>Courier:</strong> <?= htmlspecialchars($parcel['courier_name']) ?></p>
                <p><strong>Status:</strong> <?= htmlspecialchars($parcel['status']) ?></p>
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="item_number" value="<?= htmlspecialchars($parcelID) ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Matric Number</label>
                    <input type="text" name="matric_number" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Full Name</label>
                    <input type="text" name="student_name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Email</label>
                    <input type="email" name="student_email" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Phone</label>
                    <input type="text" name="student_phone" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Block</label>
                    <input type="text" name="student_block" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student House Number</label>
                    <input type="text" name="student_house" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-danger">Confirm Pickup</button>
            <a href="search-parcel.php" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    <?php else: ?>
        <div class="alert alert-warning">Parcel not found or already processed.</div>
    <?php endif; ?>
</div>
</body>
</html>
