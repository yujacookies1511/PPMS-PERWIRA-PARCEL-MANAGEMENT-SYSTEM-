<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Feedback | PPMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="Styles/student-portal.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="bg-light">

<div class="header-bar text-white text-center py-2">
  <h4 class="mb-0">PERWIRA PARCEL MANAGEMENT SYSTEM</h4>
</div>

<main class="container py-5" role="main">
  <a href="student_portal.html" class="btn btn-outline-secondary mb-4">
    <i class="fas fa-arrow-left me-2"></i> Back to Student Portal
  </a>

  <div class="card shadow mx-auto" style="max-width: 600px;">
    <div class="card-header bg-danger text-white text-center">
      <h4 class="mb-0">We Value Your Feedback</h4>
    </div>
    <div class="card-body">
      
      <!-- Show success message -->
      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success text-center">✅ Thank you! Your feedback has been submitted.</div>
      <?php endif; ?>

      <form action="submit_feedback.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" name="name" class="form-control" required pattern="[A-Za-z\s]{2,}" title="Only letters and spaces allowed" />
        </div>

        <div class="mb-3">
          <label class="form-label">Email (optional)</label>
          <input type="email" name="email" class="form-control" placeholder="example@domain.com" />
        </div>

        <div class="mb-3">
          <label class="form-label">Your Feedback</label>
          <textarea name="message" class="form-control" rows="5" placeholder="Share your suggestions, compliments, or concerns..." required></textarea>
        </div>

        <button type="submit" class="btn btn-danger w-100">Send Feedback</button>
      </form>
    </div>
  </div>
</main>

<footer class="footer text-center text-white py-3 mt-5">
  <small>© 2025 PPMS | Developed by Group11 Database</small><br />
  <small>Contact: ppms@gmail.com</small>
</footer>

</body>
</html>
