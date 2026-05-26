<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID'])) {
    header("Location: login-staff.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Missing schedule ID.");
}

$scheduleID = $_GET['id'];
$staffID = $_SESSION['staff_ID'];

// Secure deletion
$stmt = $conn->prepare("DELETE FROM ScheduleStaff WHERE ScheduleID = ? AND StaffID = ?");
$stmt->bind_param("ss", $scheduleID, $staffID);
$stmt->execute();

header("Location: edit-staff-profile.php");
exit();
