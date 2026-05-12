<?php
if (!isset($_SESSION['MEMBER'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock me-2"></i>You must <a href="index.php?hal=login">login</a> first.</div>';
    return;
}

$obj_level = new Level();
$rs_level  = $obj_level->index();
$ar_level  = [];
foreach ($rs_level as $lv) { $ar_level[] = $lv; }
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3><i class="bi bi-plus-circle text-success me-2"></i>Add Education History</h3>
  <a href="index.php?hal=studies_list" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Back
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white">
    <i class="bi bi-journal-plus me-2"></i>Add Education Form
  </div>
  <div class="card-body p-4">
    <form method="POST" action="controller/studies.php" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-semibold">
            School/University Name <span class="text-danger">*</span>
          </label>
          <input type="text" class="form-control" name="nama"
                 placeholder="Example: STT Terpadu Nurul Fikri" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">
            Education Level <span class="text-danger">*</span>
          </label>
          <select class="form-select" name="idlevel" required>
            <option value="">-- Select Level --</option>
            <?php foreach ($ar_level as $lv): ?>
            <option value="<?= $lv['id'] ?>"><?= htmlspecialchars($lv['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Description</label>
          <textarea class="form-control" name="keterangan" rows="3"
                    placeholder="Share your experiences or achievements at this school..."></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Graduation Year</label>
          <input type="number" class="form-control" name="tahun_lulus"
                 min="1990" max="<?= date('Y') + 5 ?>"
                 placeholder="Leave blank if still active">
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">School Photo</label>
          <input type="file" class="form-control" name="foto_sekolah" accept="image/*">
          <div class="form-text">Format: JPG, PNG, WEBP. Max size: 2MB.</div>
        </div>
      </div>
      <hr>
      <div class="d-flex justify-content-end gap-2">
        <a href="index.php?hal=studies_list" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-success" name="proses" value="simpan">
          <i class="bi bi-check-circle me-1"></i>Save Data
        </button>
      </div>
    </form>
  </div>
</div>