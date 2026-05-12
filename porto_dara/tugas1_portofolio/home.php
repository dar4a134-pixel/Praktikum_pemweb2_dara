<h3 class="mb-4"><i class="bi bi-house-fill text-primary me-2"></i>Welcome!</h3>

<style>
  /* Efek Foto Profil Bergerak (Hover) */
  .profile-photo-container {
    overflow: hidden; /* Memastikan foto tidak keluar border saat zoom */
    border-radius: 0.25rem 0 0 0.25rem;
  }

  .moving-photo {
    transition: transform 0.5s ease-in-out;
    object-fit: cover;
  }

  .moving-photo:hover {
    transform: scale(1.1) rotate(3deg);
  }

  /* Efek Badge Skill Bergerak */
  .moving-badge {
    display: inline-block; /* Wajib ada agar efek transform jalan */
    transition: all 0.2s ease-in-out;
    cursor: pointer;
  }

  .moving-badge:hover {
    transform: translateY(-5px) scale(1.1); /* Loncat ke atas sedikit */
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    filter: brightness(1.1);
  }

  /* Efek Kartu Mengambang */
  .skill-card {
    transition: all 0.3s ease-in-out;
    border: 1px solid #A4907C !important;
  }

  .skill-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important;
    background-color: #fcfaf8;
  }
</style>

<div class="card mb-4 shadow-sm">
  <div class="row g-0">
    <div class="col-md-4 profile-photo-container"> 
      <img src="img/foto_aku.jpeg"
           class="img-fluid moving-photo h-100" 
           style="object-fit:cover; max-height:320px;"
           alt="Profile Photo">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h4 class="card-title text-primary">
          <i class="bi bi-person-circle me-2"></i>Siti Aida Rahayu
        </h4>
        <h6 class="text-muted mb-3">Information Systems Student &bull; Class of 2025</h6>
        <p class="card-text">
          Hello! My name is <strong>Siti Aida Rahayu</strong>. I am an active student currently focused on self-development through various campus organizations.
          I possess strong communication skills and enjoy working in a team environment. I am always striving to learn and make a positive contribution to every activity I undertake.
        </p>
        <hr>
        <div class="row g-2">
          <div class="col-sm-6">
            <small><i class="bi bi-geo-alt-fill text-danger me-1"></i><strong>Location:</strong> Bogor, West Java</small>
          </div>
          <div class="col-sm-6">
            <small><i class="bi bi-calendar-fill text-info me-1"></i><strong>Date of Birth:</strong> March 20, 2006</small>
          </div>
          <div class="col-sm-6">
            <small><i class="bi bi-envelope-fill text-success me-1"></i><strong>Email:</strong> dar4a134@gmail.com</small>
          </div>
          <div class="col-sm-6">
            <small><i class="bi bi-mortarboard-fill text-warning me-1"></i><strong>Major:</strong> Information Systems</small>
          </div>
        </div>
        
        <div class="mt-3">
          <span class="badge bg-primary me-1 moving-badge">PHP</span>
          <span class="badge bg-primary me-1 moving-badge">MySQL</span>
          <span class="badge bg-primary me-1 moving-badge">HTML/CSS</span>
          <span class="badge bg-primary me-1 moving-badge">Bootstrap</span>
          <span class="badge bg-primary me-1 moving-badge">JavaScript</span>
        </div>
      </div>
      <div class="card-footer bg-transparent text-muted">
        <small><i class="bi bi-clock me-1"></i>Last updated: <?= date('d F Y') ?></small>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-center h-100 shadow-sm skill-card">
      <div class="card-body">
        <i class="bi bi-translate display-5" style="color: #8D7B68;"></i>
        <h6 class="card-title mt-2 fw-bold" style="color: #5D5B56;">Languages</h6>
        <div class="card-text small text-muted">
          <p class="mb-1"><strong>Indonesian:</strong> Native</p>
          <p class="mb-0"><strong>English:</strong> Basic</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center h-100 shadow-sm skill-card">
      <div class="card-body">
        <i class="bi bi-file-earmark-spreadsheet-fill display-5" style="color: #8D7B68;"></i>
        <h6 class="card-title mt-2 fw-bold" style="color: #5D5B56;">Microsoft Office</h6>
        <p class="card-text small text-muted">Word, Excel, PowerPoint & Data Analysis</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center h-100 shadow-sm skill-card">
      <div class="card-body">
        <i class="bi bi-people-fill display-5" style="color: #8D7B68;"></i>
        <h6 class="card-title mt-2 fw-bold" style="color: #5D5B56;">Teamwork</h6>
        <p class="card-text small text-muted">Team collaboration, communication, adaptive</p>
      </div>
    </div>
  </div>
</div>