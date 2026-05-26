<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_ID'])) {
    header("Location: login-staff.php");
    exit();
}

$staffID = $_SESSION['staff_ID'];
$success = $error = "";

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['staff_name'])) {
    $name = trim($_POST['staff_name']);
    $email = trim($_POST['staff_email']);
    $phone = trim($_POST['staff_phone']);

    $stmt = $conn->prepare("UPDATE Staff SET StaffName = ?, S_email = ?, S_phone = ? WHERE StaffID = ?");
    $stmt->bind_param("ssss", $name, $email, $phone, $staffID);
    $stmt->execute();
    $success = $stmt->affected_rows > 0 ? "Profile updated successfully." : "No changes made.";
}

// Handle add schedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    $year = intval($_POST['year']);
    $month = intval($_POST['month']);
    $week = intval($_POST['week']);
    $day = trim($_POST['day']);
    $hours = intval($_POST['workhours']);
    $start = trim($_POST['starttime']);
    $job = trim($_POST['jobscope']);

    if ($year > 0 && $month >= 1 && $month <= 12 && $week >= 1 && $week <= 5 && $hours > 0 && $job !== '') {
        $stmt = $conn->prepare("INSERT INTO ScheduleStaff (ScheduleID, year, month, week, day, workhours, StartTime, jobScope, StaffID) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisssss", $year, $month, $week, $day, $hours, $start, $job, $staffID);
        $stmt->execute();
        $success = "Schedule added successfully.";
    } else {
        $error = "Please enter valid schedule information.";
    }
}

// Fetch profile info
$stmt = $conn->prepare("SELECT StaffName, S_email, S_phone FROM Staff WHERE StaffID = ?");
$stmt->bind_param("s", $staffID);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

// Fetch schedules
$scheduleResult = $conn->prepare("SELECT ScheduleID, year, month, week, day, workhours, StartTime, jobScope FROM ScheduleStaff WHERE StaffID = ? ORDER BY year DESC, month DESC, week DESC");
$scheduleResult->bind_param("s", $staffID);
$scheduleResult->execute();
$schedules = $scheduleResult->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Staff Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="Styles/dashboard.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css">
</head>
<body>
<div class="d-flex">
  <div class="bg-white border-end p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="text-danger text-center fw-bold">PERWIRA</h4>
    <div class="text-center mb-4">
      <img src="image/user.png" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
      <p class="fw-bold mt-2 mb-0">ID: <?= htmlspecialchars($staffID) ?></p>
      <p class="mb-0">Name: <?= htmlspecialchars($staff['StaffName']) ?></p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="staff-dashboard.php" class="nav-link">Dashboard</a></li>
      <li class="nav-item"><a href="register-parcel.php" class="nav-link">Register Parcel</a></li>
      <li class="nav-item"><a href="search-parcel.php" class="nav-link">Search Parcel</a></li>
      <li class="nav-item"><a href="edit-staff-profile.php" class="nav-link active">Edit Profile</a></li>
      <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger">Logout</a></li>
    </ul>
  </div>

  <div class="flex-grow-1 p-4">
    <h3 class="text-danger fw-bold mb-4">Edit Profile</h3>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" class="row g-3 mb-5">
      <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="staff_name" value="<?= htmlspecialchars($staff['StaffName']) ?>" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="staff_email" value="<?= htmlspecialchars($staff['S_email']) ?>" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="staff_phone" value="<?= htmlspecialchars($staff['S_phone']) ?>" class="form-control">
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-danger">Save Changes</button>
      </div>
    </form>

    <h4 class="text-danger mb-3">Work Schedule</h4>
    <form method="POST" class="row g-3 mb-4">
      <input type="hidden" name="add_schedule" value="1">
      <div class="col-md-2"><input type="number" name="year" class="form-control" placeholder="Year" required></div>
      <div class="col-md-2"><input type="number" name="month" class="form-control" placeholder="Month" required></div>
      <div class="col-md-2"><input type="number" name="week" class="form-control" placeholder="Week" required></div>
      <div class="col-md-2">
        <select name="day" class="form-select" required>
          <option>Monday</option><option>Tuesday</option><option>Wednesday</option>
          <option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option>
        </select>
      </div>
      <div class="col-md-2"><input type="time" name="starttime" class="form-control" required></div>
      <div class="col-md-2"><input type="number" name="workhours" class="form-control" placeholder="Hours" required></div>
      <div class="col-md-12"><input type="text" name="jobscope" class="form-control" placeholder="Job Scope" required></div>
      <div class="col-12"><button type="submit" class="btn btn-outline-success">Add Schedule</button></div>
    </form>

    <div class="table-responsive mb-5">
      <table class="table table-bordered">
        <thead class="table-light">
          <tr>
            <th>Year</th><th>Month</th><th>Week</th><th>Day</th>
            <th>Start Time</th><th>Work Hours</th><th>Job Scope</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $schedules->fetch_assoc()): ?>
            <tr>
              <td><?= $row['year'] ?></td>
              <td><?= $row['month'] ?></td>
              <td><?= $row['week'] ?></td>
              <td><?= htmlspecialchars($row['day']) ?></td>
              <td><?= htmlspecialchars($row['StartTime']) ?></td>
              <td><?= htmlspecialchars($row['workhours']) ?></td>
              <td><?= htmlspecialchars($row['jobScope']) ?></td>
              <td>
                <a href="edit-schedule.php?id=<?= urlencode($row['ScheduleID']) ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete-schedule.php?id=<?= urlencode($row['ScheduleID']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this schedule?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <h4 class="text-danger mb-3">Calendar View</h4>
    <div id="calendar"></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const calendarEl = document.getElementById('calendar');
  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    events: [
      <?php
      $scheduleResult->execute();
      $schedules = $scheduleResult->get_result();
      while ($event = $schedules->fetch_assoc()):
        $date = sprintf('%04d-%02d-%02d', $event['year'], $event['month'], $event['week'] * 7);
        echo "{ title: '" . addslashes($event['jobScope']) . "', start: '" . $date . "' },";
      endwhile;
      ?>
    ]
  });
  calendar.render();
});
</script>
</body>
</html>
