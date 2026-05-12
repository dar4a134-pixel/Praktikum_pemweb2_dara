<!-- HEADER: Carousel Bootstrap -->
<div id="carouselPortofolio" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselPortofolio" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselPortofolio" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselPortofolio" data-bs-slide-to="2"></button>
  </div>
  
  <div class="carousel-inner shadow-sm">
    <!-- Slide 1: Welcome -->
    <div class="carousel-item active">
      <!-- Pastikan file p1.jpg ada di folder IMG -->
      <img src="IMG/p1.jpg" class="d-block w-100" alt="Welcome Banner">
      <div class="carousel-caption d-none d-md-block">
        <h4><i class="bi bi-person-circle me-2"></i>Welcome to My Portfolio</h4>
        <p>Information Systems Student at STT Terpadu Nurul Fikri</p>
      </div>
    </div>

    <!-- Slide 2: Skills -->
    <div class="carousel-item">
      <img src="IMG/p2.jpg" class="d-block w-100" alt="Web Development Banner">
      <div class="carousel-caption d-none d-md-block">
        <h4><i class="bi bi-code-slash me-2"></i>Creative Web Engineering</h4>
        <p>Blending technical logic with artistic drawing passion to create visually stunning and user  friendly digital experiences</p>
      </div>
    </div>

    <!-- Slide 3: Education -->
    <div class="carousel-item">
      <img src="IMG/p3.jpg" class="d-block w-100" alt="Education Journey Banner">
      <div class="carousel-caption d-none d-md-block">
        <h4><i class="bi bi-mortarboard me-2"></i>Educational Journey</h4>
        <p>My academic path from early childhood to higher education</p>
      </div>
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselPortofolio" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselPortofolio" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>