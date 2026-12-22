<?php
$s = array_merge([
    'full_name' => '', 'father_name' => '', 'dob' => '', 'gender' => '',
    'email' => '', 'phone' => '', 'department' => '', 'year' => '', 'address' => ''
], $s ?? []);
?>
<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" required maxlength="100" value="<?= e($s['full_name']) ?>">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Father's Name</label>
    <input type="text" name="father_name" class="form-control" required maxlength="100" value="<?= e($s['father_name']) ?>">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Date of Birth</label>
    <input type="date" name="dob" id="dob" class="form-control" required value="<?= e($s['dob']) ?>">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label d-block">Gender</label>
    <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" value="<?= $g ?>" id="g<?= $g ?>" required <?= $s['gender'] === $g ? 'checked' : '' ?>>
        <label class="form-check-label" for="g<?= $g ?>"><?= $g ?></label>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required value="<?= e($s['email']) ?>">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Phone (10 digits)</label>
    <input type="text" name="phone" class="form-control" required pattern="[0-9]{10}" maxlength="10" value="<?= e($s['phone']) ?>">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Department</label>
    <select name="department" class="form-select" required>
      <option value="">Select</option>
      <?php foreach ($DEPARTMENTS as $d): ?>
        <option <?= $s['department'] === $d ? 'selected' : '' ?>><?= $d ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Year</label>
    <select name="year" class="form-select" required>
      <option value="">Select</option>
      <?php for ($i = 1; $i <= 4; $i++): ?>
        <option value="<?= $i ?>" <?= (int)$s['year'] === $i ? 'selected' : '' ?>><?= $i ?></option>
      <?php endfor; ?>
    </select>
  </div>
  <div class="col-12 mb-3">
    <label class="form-label">Address</label>
    <textarea name="address" class="form-control" rows="2" required maxlength="255"><?= e($s['address']) ?></textarea>
  </div>
</div>