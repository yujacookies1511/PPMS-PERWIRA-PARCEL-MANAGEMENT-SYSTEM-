<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID'])) {
    header("Location: login-staff.php");
    exit();
}

$staffID = $_SESSION['staff_ID'];

if (!isset($_GET['id'])) {
    die("Missing schedule ID.");
}

$scheduleID = $_GET['id'];

// Fetch existing schedule
$stmt = $conn->prepare("SELECT * FROM ScheduleStaff WHERE ScheduleID = ? AND StaffID = ?");
$stmt->bind_param("ss", $scheduleID, $staffID);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Schedule not found.");
}
$schedule = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $year = $_POST['year'];
    $month = $_POST['month'];
    $week = $_POST['week'];
    $day = $_POST['day'];
    $start = $_POST['starttime'];
    $hours = $_POST['workhours'];
    $job = $_POST['jobscope'];

    $update = $conn->prepare("UPDATE ScheduleStaff SET year = ?, month = ?, week = ?, day = ?, StartTime = ?, workhours = ?, jobScope = ? WHERE ScheduleID = ? AND StaffID = ?");
    $update->bind_param("iiissssss", $year, $month, $week, $day, $start, $hours, $job, $scheduleID, $staffID);
    $update->execute();

    header("Location: edit-staff-profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white"><strong>Edit Schedule</strong></div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4"><input type="number" name="year" value="<?= $schedule['year'] ?>" class="form-control" required></div>
                <div class="col-md-4"><input type="number" name="month" value="<?= $schedule['month'] ?>" class="form-control" required></div>
                <div class="col-md-4"><input type="number" name="week" value="<?= $schedule['week'] ?>" class="form-control" required></div>
                <div class="col-md-6">
                    <select name="day" class="form-select" required>
                        <?php
                        $days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
                        foreach ($days as $d) {
                            $sel = $d == $schedule['day'] ? "selected" : "";
                            echo "<option value=\"$d\" $sel>$d</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3"><input type="time" name="starttime" value="<?= $schedule['StartTime'] ?>" class="form-control" required></div>
                <div class="col-md-3"><input type="number" name="workhours" value="<?= $schedule['workhours'] ?>" class="form-control" required></div>
                <div class="col-12"><input type="text" name="jobscope" value="<?= htmlspecialchars($schedule['jobScope']) ?>" class="form-control" required></div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">Save Changes</button>
                    <a href="edit-staff-profile.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
