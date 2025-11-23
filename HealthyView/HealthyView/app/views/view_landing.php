<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a HealthyView</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; padding: 80px 0; }
        .feature-icon { font-size: 2.5rem; color: #0d6efd; margin-bottom: 15px; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
      <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="bi bi-bar-chart-line-fill"></i> HealthyView
        </a>
        <div class="d-flex">
          <a href="index.php?action=showLogin" class="btn btn-outline-primary me-2">Iniciar Sesión</a>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section mt-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">Tu Salud, Tu Control</h1>
            <p class="lead mb-4">La plataforma integral que conecta pacientes y médicos para un monitoreo nutricional efectivo y el impulso de hábitos saludables.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a class="btn btn-light btn-lg px-4 text-primary fw-bold" href="index.php?action=showRegister">Comenzar Ahora</a>
                <a class="btn btn-outline-light btn-lg px-4" href="#features">Conocer Más</a>
            </div>
        </div>
    </header>

    <!-- Features -->
    <section class="py-5" id="features">
        <div class="container px-5 my-5">
            <div class="row gx-5 text-center">
                <div class="col-lg-4 mb-5">
                    <div class="feature-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                    <h2 class="h4 fw-bold">Seguimiento Clínico</h2>
                    <p class="text-muted">Registra tu evolución de peso e IMC. Visualiza tu progreso con gráficas detalladas y recibe retroalimentación médica.</p>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="feature-icon"><i class="bi bi-calendar-check"></i></div>
                    <h2 class="h4 fw-bold">Gestión de Citas</h2>
                    <p class="text-muted">Agenda, reprograma y consulta tus citas médicas de forma sencilla. Evita conflictos de horario automáticamente.</p>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="feature-icon"><i class="bi bi-people"></i></div>
                    <h2 class="h4 fw-bold">Comunidad Activa</h2>
                    <p class="text-muted">Únete a nuestro foro. Comparte logros, sube fotos, recibe consejos de expertos y motívate con otros usuarios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container"><p class="m-0">Copyright &copy; HealthyView 2025. Todos los derechos reservados.</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>