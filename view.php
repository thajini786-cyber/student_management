<?php
require_once 'db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$s = $stmt->get_result()->fetch_assoc();
include 'header.php';

if (!$s) {
    echo '<div class="alert alert-danger">Student not found.</div>';
    include 'footer.php';
    exit;
}
?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card shadow-sm"><div class="card-body">
      <h3 class="mb-3">
        <?= e($s['full_name']) ?>
        <span class="badge bg-primary fs-6"><?= e($s['reg_no']) ?></span>
      </h3>
      <table class="table table-borderless mb-3">
        <tr><th>Father's Name</th><td><?= e($s['father_name']) ?></td></tr>
        <tr><th>Date of Birth</th><td><?= e($s['dob']) ?></td></tr>
        <tr><th>Gender</th><td><?= e($s['gender']) ?></td></tr>
        <tr><th>Email</th><td><?= e($s['email']) ?></td></tr>
        <tr><th>Phone</th><td><?= e($s['phone']) ?></td></tr>
        <tr><th>Department</th><td><?= e($s['department']) ?></td></tr>
        <tr><th>Year</th><td><?= (int)$s['year'] ?></td></tr>
        <tr><th>Address</th><td><?= nl2br(e($s['address'])) ?></td></tr>
        <tr><th>Registered On</th><td><?= e($s['registered_at']) ?></td></tr>
      </table>
      <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-warning">Edit</a>
      <a href="students.php" class="btn btn-secondary">Back</a>
    </div></div>
  </div>
</div>
<?php include 'footer.php'; ?>