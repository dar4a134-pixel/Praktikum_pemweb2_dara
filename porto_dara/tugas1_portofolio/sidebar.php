<!-- SIDEBAR: List Group Bootstrap -->
<?php
$obj_level   = new Level();
$obj_studies = new Studies();
$rs_level    = $obj_level->index();
$rs_studies  = $obj_studies->index();
$total_level    = 0;
$total_studies  = 0;
$ar_level = [];
foreach ($rs_level as $lv) { $ar_level[] = $lv; $total_level++; }
foreach ($rs_studies as $st) { $total_studies++; }
?>

<div class="sidebar-card">

  <!-- Navigation -->
  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-primary text-white fw-bold">
      <i class="bi bi-grid-fill me-2"></i>Navigation
    </div>
    <div class="list-group list-group-flush">
      <a href="index.php?hal=home" class="list-group-item list-group-item-action">
        <i class="bi bi-house me-2"></i>Home
      </a>
      <a href="index.php?hal=about" class="list-group-item list-group-item-action">
        <i class="bi bi-person me-2"></i>About Me
      </a>
      <a href="index.php?hal=contact" class="list-group-item list-group-item-action">
        <i class="bi bi-envelope me-2"></i>Contact Me
      </a>
      <a href="index.php?hal=level_list" class="list-group-item list-group-item-action">
        <i class="bi bi-list-ol me-2"></i>Level
      </a>
      <a href="index.php?hal=studies_list" class="list-group-item list-group-item-action">
        <i class="bi bi-journal-bookmark me-2"></i>Studies
      </a>
    </div>
  </div>

  <!-- Education Levels -->
  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-primary text-white fw-bold">
      <i class="bi bi-bookmark-fill me-2"></i>Education Levels
    </div>
    <div class="list-group list-group-flush">
      <?php foreach ($ar_level as $lv): 
        $nama_db = strtoupper($lv['nama']);
        
        // Logika Penggantian Nama & Ikon Estetik
        if ($nama_db == 'TK' || $nama_db == 'PAUD') { 
            $display_name = 'PAUD'; 
            $icon = "bi-backpack";
        } elseif ($nama_db == 'SD') { 
            $display_name = 'SD'; 
            $icon = "bi-book";
        } elseif ($nama_db == 'SMP') { 
            $display_name = 'SMP'; 
            $icon = "bi-pencil-square";
        } elseif ($nama_db == 'SMA' || $nama_db == 'SMK') { 
            $display_name = 'SMK'; 
            $icon = "bi-mortarboard";
        } elseif ($nama_db == 'S1') { 
            $display_name = 'S1'; 
            $icon = "bi-award";
        } else {
            // Melewati D3, S2, S3 agar tidak muncul
            continue; 
        }
      ?>
      <div class="list-group-item py-2">
        <i class="bi <?= $icon ?> me-2 text-info"></i>
        <span class="small fw-medium"><?= $display_name ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <!-- Statistics -->
  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-primary text-white fw-bold">
      <i class="bi bi-bar-chart-fill me-2"></i>Statistics
    </div>
    <div class="list-group list-group-flush">
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <span><i class="bi bi-layers me-2" style="color: #8D7B68;"></i>Total Levels</span>
        <span class="badge rounded-pill" style="background-color: #A4907C; color: white;">
    <?= $total_level ?></span>
      </div>
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <span><i class="bi bi-mortarboard me-2" style="color: #8D7B68;"></i>Total Institutions</span>
        <span class="badge rounded-pill" style="background-color: #A4907C; color: white;">
    <?= $total_studies ?></span>
      </div>
    </div>
  </div>
  <!-- Date -->
  <div class="card shadow-sm text-center">
    <div class="card-body py-2">
      <small class="text-muted">
        <i class="bi bi-calendar3 me-1"></i><?= date('d F Y') ?>
      </small>
    </div>
  </div>

</div>