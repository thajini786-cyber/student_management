<?php
require_once 'db.php';
$total = $conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'];
$depts = $conn->query("SELECT department, COUNT(*) c FROM students GROUP BY department ORDER BY department");
include 'header.php';
?>
<div class="hero text-center p-5 rounded mb-4">
  <h1 class="display-5 fw-bold">Student Management System</h1>
  <p class="lead">Register students and manage their details.</p>
  <a href="register.php" class="btn btn-light btn-lg me-2">Register Student</a>
  <a href="students.php" class="btn btn-outline-light btn-lg">View Students</a>
</div>

<div class="row g-3 text-center">
  <div class="col-6 col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <h2 class="text-primary"><?= (int)$total ?></h2>
      <p class="mb-0">Total Students</p>
    </div></div>
  </div>
  <?php while ($d = $depts->fetch_assoc()): ?>
  <div class="col-6 col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <h2 class="text-success"><?= (int)$d['c'] ?></h2>
      <p class="mb-0"><?= e($d['department']) ?></p>
    </div></div>
  </div>
  <?php endwhile; ?>
</div>
<?php include 'footer.php'; ?>