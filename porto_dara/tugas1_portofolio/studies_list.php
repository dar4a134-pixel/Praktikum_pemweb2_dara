<!-- STUDIES: List / READ -->
<?php
$obj_studies = new Studies();
$rs          = $obj_studies->index();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-journal-bookmark text-primary me-2"></i>Educational Background</h3>
    <?php if (isset($_SESSION['MEMBER'])): ?>
        <a href="index.php?hal=studies_form" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Add Study
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th class="text-center" width="50">No</th>
                    <th width="80">Photo</th>
                    <th>Institution Name</th>
                    <th class="text-center">Level</th>
                    <th class="text-center">Graduated</th>
                    <th>Description</th>
                    <?php if (isset($_SESSION['MEMBER'])): ?>
                        <th class="text-center" width="120">Action</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $no  = 1;
                $ada = false;
                foreach ($rs as $row):
                    $ada = true;
                    $foto = $row['foto_sekolah'];
                    $path = 'IMG/' . $foto;
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td>
                            <?php if ($foto && file_exists($path)): ?>
                                <img src="<?= $path ?>" class="img-sekolah" alt="photo">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width:65px; height:50px;">
                                    <i class="bi bi-building text-muted fs-4"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td class="text-center">
                            <span class="badge bg-primary"><?= htmlspecialchars($row['nama_level']) ?></span>
                        </td>
                        <td class="text-center">
                            <?php if ($row['tahun_lulus']): ?>
                                <span class="badge bg-success"><?= $row['tahun_lulus'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Active</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted"><?= htmlspecialchars($row['keterangan'] ?? '-') ?></small>
                        </td>
                        <?php if (isset($_SESSION['MEMBER'])): ?>
                            <td class="text-center">
                                <a href="index.php?hal=studies_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="controller/studies.php?act=hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this data?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$ada): ?>
                    <tr>
                        <td colspan="<?= isset($_SESSION['MEMBER']) ? 7 : 6 ?>" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>No educational data available.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!isset($_SESSION['MEMBER'])): ?>
<div class="p-3 bg-primary text-white rounded shadow-sm mt-3 d-flex align-items-center">
    <i class="bi bi-lock-fill me-2"></i>
    <span>
        Please <a href="index.php?hal=login" class="text-white fw-bold text-decoration-underline">Login</a> to manage your study records.
    </span>
</div>
<?php endif; ?>