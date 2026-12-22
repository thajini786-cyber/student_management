<?php
require_once 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        "INSERT INTO students (full_name, father_name, dob, gender, email, phone, department, year, address)
         VALUES (?,?,?,?,?,?,?,?,?)"
    );
    $stmt->bind_param(
        "sssssssis",
        $_POST['full_name'], $_POST['father_name'], $_POST['dob'], $_POST['gender'],
        $_POST['email'], $_POST['phone'], $_POST['department'], $_POST['year'], $_POST['address']
    );
    try {
        $stmt->execute();
        $id  = $conn->insert_id;
        $reg = 'STU' . date('Y') . str_pad($id, 4, '0', STR_PAD_LEFT);
        $u = $conn->prepare("UPDATE students SET reg_no=? WHERE id=?");
        $u->bind_param("si", $reg, $id);
        $u->execute();
        header("Location: view.php?id=$id&msg=" . urlencode("Registration successful. Reg No: $reg"));
        exit;
    } catch (mysqli_sql_exception $ex) {
        $error = ($ex->getCode() == 1062)
            ? "This email is already registered."
            : "Could not save the registration.";
    }
}

include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm"><div class="card-body">
      <h3 class="mb-3">Student Registration Form</h3>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <?php $s = $_POST ?: []; include 'form_fields.php'; ?>
        <button class="btn btn-primary">Register</button>
        <a href="register.php" class="btn btn-outline-secondary">Reset</a>
      </form>
    </div></div>
  </div>
</div>
<?php include 'footer.php'; ?>