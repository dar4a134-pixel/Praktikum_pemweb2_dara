<h3 class="mb-4"><i class="bi bi-person-fill text-primary me-2"></i>About Me</h3>
<p class="text-muted mb-4">A glimpse into my world: my passions, personal habits, and experiences in organization.</p>

<style>
  /* 1. Efek pada Header Akordion */
  .accordion-button:not(.collapsed) {
    background-color: #f8f9ff;
    color: #0d6efd;
    font-weight: bold;
  }
  
  .accordion-item {
    transition: all 0.3s ease;
  }

  .accordion-item:hover {
    border-color: #0d6efd;
  }

  /* 2. Efek pada Passions (Hobi) & Habits */
  .passion-item, .habit-card {
    transition: all 0.3s ease-in-out;
    cursor: default;
  }

  .passion-item:hover {
    background-color: #fdfdfd;
    transform: translateX(10px);
  }

  .passion-item i, .habit-card i {
    transition: transform 0.3s ease;
  }

  .passion-item:hover i {
    transform: scale(1.3) rotate(10deg);
  }

  /* 3. Efek pada Kartu Habit (Dulu Food Card) */
  .habit-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.1);
  }

  .habit-card:hover i {
    transform: scale(1.2);
  }

  /* 4. Efek pada Pengalaman Organisasi */
  .org-card {
    transition: all 0.3s ease;
  }

  .org-card:hover {
    transform: scale(1.02);
    box-shadow: 5px 5px 15px rgba(0,0,0,0.05);
    background-color: #fff;
  }
</style>

<div class="accordion shadow-sm" id="accordionAbout">

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHobi">
        <i class="bi bi-palette me-2 text-primary"></i><strong>My Passions</strong>
      </button>
    </h2>
    <div id="collapseHobi" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="d-flex align-items-start gap-3 passion-item">
              <i class="bi bi-brush fs-3 text-primary"></i>
              <div>
                <h6 class="mb-1">Drawing</h6>
                <small class="text-muted">Translating imagination into meaningful visual stories.</small>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start gap-3 passion-item">
              <i class="bi bi-gem fs-3 text-success"></i>
              <div>
                <h6 class="mb-1">Beading</h6>
                <small class="text-muted">Finding mindfulness through the intricate art of crafting.</small>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start gap-3 passion-item">
              <i class="bi bi-music-note-beamed fs-3 text-warning"></i>
              <div>
                <h6 class="mb-1">Music</h6>
                <small class="text-muted">Expressing emotions through the harmony of notes and lyrics.</small>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start gap-3 passion-item">
              <i class="bi bi-lightning-charge fs-3 text-danger"></i>
              <div>
                <h6 class="mb-1">Muay Thai</h6>
                <small class="text-muted">Channeling positive energy while building inner strength.</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHabit">
        <i class="bi bi-check-circle-fill me-2 text-info"></i><strong>Personal Habits</strong>
      </button>
    </h2>
    <div id="collapseHabit" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="row g-3">
          <div class="col-md-4 text-center">
            <div class="card border-info h-100 habit-card">
              <div class="card-body">
                <i class="bi bi-clock-history fs-1 text-info"></i>
                <h6 class="mt-2">Discipline</h6>
                <small class="text-muted">Value time as a resource for consistent growth and productivity.</small>
              </div>
            </div>
          </div>
          <div class="col-md-4 text-center">
            <div class="card border-primary h-100 habit-card">
              <div class="card-body">
                <i class="bi bi-book fs-1 text-primary"></i>
                <h6 class="mt-2">Always Learning</h6>
                <small class="text-muted">Curiosity-driven approach to master new skills in IT and beyond.</small>
              </div>
            </div>
          </div>
          <div class="col-md-4 text-center">
            <div class="card border-danger h-100 habit-card">
              <div class="card-body">
                <i class="bi bi-shield-check fs-1 text-danger"></i>
                <h6 class="mt-2">Resilience</h6>
                <small class="text-muted">Turning challenges and "bugs" into opportunities for better solutions.</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrg">
        <i class="bi bi-people-fill me-2 text-success"></i><strong>Organizational Experience</strong>
      </button>
    </h2>
    <div id="collapseOrg" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="card mb-3 border-start border-4 border-primary org-card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-primary mb-1"><i class="bi bi-building me-2"></i>Social Masyarakat Staff – BEM STT NF</h6>
              <span class="badge bg-primary">2026 - present</span>
            </div>
            <p class="small text-muted mb-0">Responsible for community outreach programs to enhance social contribution.</p>
          </div>
        </div>
        <div class="card mb-3 border-start border-4 border-success org-card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-success mb-1"><i class="bi bi-heart-pulse me-2"></i>Health Unit Staff – PMR</h6>
              <span class="badge bg-success">2020 - 2022</span>
            </div>
            <p class="small text-muted mb-0">Served as the front line in health services and first aid.</p>
          </div>
        </div>
        <div class="card border-start border-4 border-warning org-card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-warning mb-1"><i class="bi bi-compass me-2"></i>Scouts (Pramuka)</h6>
              <span class="badge bg-warning text-dark">2017 - 2022</span>
            </div>
            <p class="small text-muted mb-0">Active member focusing on leadership training and survival skills.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>