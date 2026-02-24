<template>
  <div class="app-wrapper">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
      <div class="container">
        <router-link class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" to="/">
          <i class="fas fa-car-side"></i>
          <span>HasználtAutó<span class="text-warning">Portál</span></span>
        </router-link>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
              <router-link class="nav-link fw-medium" to="/" exact-active-class="active">Kezdőlap</router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link fw-medium" to="/cars" active-class="active">Autók</router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link fw-medium" to="/sell" active-class="active">Hirdetés feladása</router-link>
            </li>
            <li class="nav-item ms-lg-3">
              <router-link to="/sell" class="btn btn-primary px-4 rounded-pill">
                <i class="fas fa-plus me-2"></i>Eladás
              </router-link>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main>
      <router-view />
    </main>

    <footer class="ftco-footer ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">
                <span class="text-primary">HasználtAutó</span><span class="text-warning">Portál</span>
              </h2>
              <p>Találja meg álmai autóját gyorsan és egyszerűen. Több ezer ellenőrzött hirdetés egy helyen.</p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><i class="fab fa-facebook"></i></a></li>
                <li class="ftco-animate"><a href="#"><i class="fab fa-instagram"></i></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Információk</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Rólunk</a></li>
                <li><a href="#" class="py-2 d-block">Szolgáltatások</a></li>
                <li><a href="#" class="py-2 d-block">Kapcsolat</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Segítség</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">GYIK</a></li>
                <li><a href="#" class="py-2 d-block">Hirdetésfeladás</a></li>
                <li><a href="#" class="py-2 d-block">Adatvédelem</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Kapcsolat</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li><i class="fas fa-map-marker-alt me-2"></i><span class="text">Budapest, Magyarország</span></li>
                  <li><i class="fas fa-phone me-2"></i><span class="text">+36 1 234 5678</span></li>
                  <li><i class="fas fa-envelope me-2"></i><span class="text">info@hasznaltauto.hu</span></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">
            <p>&copy; 2024 HasználtAutóPortál. Minden jog fenntartva.</p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<style>
:root {
  --primary: #1089ff;
  --secondary: #01d28e;
  --warning: #f5a623;
  --dark: #000000;
  --light: #f8f9fa;
}

body {
  font-family: 'Poppins', sans-serif;
  background: #fff;
  color: #666;
  overflow-x: hidden;
}

.app-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.navbar {
  padding: 1rem 0;
  transition: all 0.3s ease;
}

.navbar-brand {
  font-size: 1.5rem;
  color: #000 !important;
}

.nav-link {
  color: #000 !important;
  font-size: 0.95rem;
  padding: 0.5rem 1rem !important;
  transition: color 0.3s;
}

.nav-link:hover,
.nav-link.active {
  color: var(--primary) !important;
}

.btn-primary {
  background: var(--primary) !important;
  border-color: var(--primary) !important;
}

.btn-primary:hover {
  background: #0d7be5 !important;
  border-color: #0d7be5 !important;
}

.text-primary {
  color: var(--primary) !important;
}

.text-warning {
  color: var(--warning) !important;
}

.ftco-footer {
  background: #1a1a1a;
  color: rgba(255,255,255,0.7);
  padding: 5em 0 2em 0;
  margin-top: auto;
}

.ftco-footer a {
  color: rgba(255,255,255,0.7);
  text-decoration: none;
  transition: color 0.3s;
}

.ftco-footer a:hover {
  color: var(--primary);
}

.ftco-heading-2 {
  font-size: 1.2rem;
  color: #fff;
  margin-bottom: 20px;
  font-weight: 600;
}

.ftco-footer-social li {
  display: inline-block;
  margin-right: 10px;
}

.ftco-footer-social li a {
  height: 40px;
  width: 40px;
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
  display: block;
  text-align: center;
  line-height: 40px;
  color: #fff;
}

.ftco-footer-social li a:hover {
  background: var(--primary);
}

.block-23 ul {
  padding: 0;
  list-style: none;
}

.block-23 ul li {
  margin-bottom: 10px;
}

main {
  padding-top: 76px;
}

@media (max-width: 991px) {
  main {
    padding-top: 60px;
  }
}
</style>