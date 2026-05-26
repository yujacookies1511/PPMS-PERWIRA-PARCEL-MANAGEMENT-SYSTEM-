<?php
$conn = new mysqli("localhost", "root", "", "ppms_database");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Student info
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $block = $_POST['block'];
    $house = $_POST['house'];

    // Parcel info
    $tracking = $_POST['tracking'];
    $parcelColour = $_POST['colour'];
    $nameOnParcel = $_POST['parcel_name'];

    // Check if parcel exists
    $checkParcel = $conn->prepare("SELECT * FROM Parcel WHERE TrackingNumber = ?");
    $checkParcel->bind_param("s", $tracking);
    $checkParcel->execute();
    $parcel = $checkParcel->get_result()->fetch_assoc();

    if (!$parcel) {
        $error = "❌ This parcel is not registered in the system. Please contact the staff.";
    } else {
        // Insert student if not exists
        $checkStudent = $conn->prepare("SELECT * FROM Student WHERE Matric_number = ?");
        $checkStudent->bind_param("s", $matric);
        $checkStudent->execute();
        $student = $checkStudent->get_result()->fetch_assoc();

        if (!$student) {
            $stmt = $conn->prepare("INSERT INTO Student (Matric_number, STU_name, STU_email, STU_phone, STU_Block, STU_housenumber)
                                    VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $matric, $name, $email, $phone, $block, $house);
            $stmt->execute();
        }

        // Check for duplicate order
        $checkOrder = $conn->prepare("SELECT * FROM `Order` WHERE TrackingNumber = ?");
        $checkOrder->bind_param("s", $tracking);
        $checkOrder->execute();
        if ($checkOrder->get_result()->num_rows > 0) {
            $error = "⚠️ A delivery request for this parcel has already been made.";
        } else {
            $orderID = 'ORD' . rand(1000, 9999);
            $timestamp = date("Y-m-d H:i:s");
            $status = 'pending';

            $stmt = $conn->prepare("INSERT INTO `Order` (OrderID, Timestamp_order, order_status, Matric_number, TrackingNumber)
                                    VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $orderID, $timestamp, $status, $matric, $tracking);
            if ($stmt->execute()) {
                $success = "✅ Delivery request submitted. Order ID: $orderID";
            } else {
                $error = "❌ Failed to create delivery request.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Parcel Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="col-md-10 mx-auto bg-white p-4 shadow rounded">
        <h3 class="mb-4">📦 Request Parcel Delivery</h3>
        <a href="student_portal.html" class="btn btn-light btn-sm">
            <i class="fas fa-arrow-left"></i> Back
          </a>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <h5>👤 Student Information</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Matric Number</label>
                    <input type="text" name="matric" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Block</label>
                    <input type="text" name="block" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>House Number</label>
                    <input type="text" name="house" class="form-control" required>
                </div>
            </div>

            <h5 class="mt-4">📬 Parcel Information</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Tracking Number</label>
                    <input type="text" name="tracking" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Parcel Colour</label>
                    <select name="colour" class="form-select" required>
                        <option value="">-- Select Parcel Colour --</option>
                        <option value="Red">Red</option>
                        <option value="Blue">Blue</option>
                        <option value="Green">Green</option>
                        <option value="Yellow">Yellow</option>
                        <option value="Black">Black</option>
                        <option value="White">White</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Name on Parcel</label>
                    <input type="text" name="parcel_name" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Delivery Request</button>
        </form>
    </div>
</div>
</body>
</html>
