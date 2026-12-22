<?php
require_once 'db.php';
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
include 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h3 class="mb-0">Registered Students</h3>
  <div class="d-flex gap-2">
    <input type="text" id="search" class="form-control w-auto" placeholder="Search...">
    <a href="register.php" class="btn btn-primary">+ Register</a>
  </div>
</div>

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle" id="dataTable">
    <thead class="table-primary">
      <tr>
        <th>Reg No</th><th>Name</th><th>Email</th><th>Phone</th>
        <th>Dept</th><th>Year</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($r = $result->fetch_assoc()): ?>
      <tr>
        <td><?= e($r['reg_no']) ?></td>
        <td><?= e($r['full_name']) ?></td>
        <td><?= e($r['email']) ?></td>
        <td><?= e($r['phone']) ?></td>
        <td><?= e($r['department']) ?></td>
        <td><?= (int)$r['year'] ?></td>
        <td class="text-nowrap">
          <a href="view.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-info">View</a>
          <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <form method="post" action="delete.php" class="d-inline delete-form">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'footer.php'; ?>