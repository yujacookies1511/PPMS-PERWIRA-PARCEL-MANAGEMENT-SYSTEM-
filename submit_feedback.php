<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "ppms_database");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize and validate inputs
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);

if (empty($name) || empty($message)) {
    die("Name and feedback are required.");
}

// Optional: escape HTML to prevent injection
$name = htmlspecialchars($name);
$email = htmlspecialchars($email);
$message = htmlspecialchars($message);

// Create feedback table if not exists
$conn->query("
CREATE TABLE IF NOT EXISTS Feedback (
    FeedbackID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

// Insert into feedback table
$stmt = $conn->prepare("INSERT INTO Feedback (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);
$stmt->execute();

// Redirect back with success message
header("Location: student-feedback.php?success=1");
exit;
?>
