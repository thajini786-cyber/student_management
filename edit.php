?php
require_once 'db.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        "UPDATE students SET full_name=?, father_name=?, dob=?, gender=?, email=?,
         phone=?, department=?, year=?, address=? WHERE id=?"
    );
    $stmt->bind_param(
        "sssssssisi",
        $_POST['full_name'], $_POST['father_name'], $_POST['dob'], $_POST['gender'],
        $_POST['email'], $_POST['phone'], $_POST['department'], $_POST['year'],
        $_POST['address'], $id
    );
    try {
        $stmt->execute();
        header("Location: students.php?msg=" . urlencode("Student updated successfully"));
        exit;
    } catch (mysqli_sql_exception $ex) {
        $error = ($ex->getCode() == 1062)
            ? "This email is already registered."
            : "Could not update the student.";
    }
}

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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg = $s['reg_no'];
    $s = $_POST;          // keep what the user typed if the update failed
    $s['reg_no'] = $reg;
}
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm"><div class="card-body">
      <h3 class="mb-3">Edit Student <span class="badge bg-primary fs-6"><?= e($s['reg_no']) ?></span></h3>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php include 'form_fields.php'; ?>
        <button class="btn btn-primary">Update</button>
        <a href="students.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div></div>
  </div>
</div>
<?php include 'footer.php'; ?>