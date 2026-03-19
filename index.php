<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebMaintenance - Votre assistant de maintenance informatique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand animate__animated animate__fadeIn" href="#">
                <i class="fas fa-tools"></i> WebMaintenance
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#accueil">Accueil</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Maintenance
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="maintenance-preventive.php">Préventive</a></li>
                            <li><a class="dropdown-item" href="maintenance-corrective.php">Corrective</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tutoriels.php">Tutoriels</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="diagnostic.php">Diagnostic</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="accueil" class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInLeft">
                        Gardez votre ordinateur en parfait état
                    </h1>
                    <p class="lead animate__animated animate__fadeInLeft animate__delay-1s">
                        Découvrez nos guides complets pour la maintenance préventive et corrective de votre PC. 
                        Apprenez à optimiser, protéger et réparer votre ordinateur comme un professionnel.
                    </p>
                    <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                        <a href="maintenance-preventive.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-shield-alt"></i> Maintenance Préventive
                        </a>
                        <a href="diagnostic.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-search"></i> Diagnostic
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Maintenance informatique" class="img-fluid rounded shadow animate__animated animate__fadeInRight">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary bg-opacity-10 rounded"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp">
                        <div class="card-body">
                            <i class="fas fa-broom fa-3x text-primary mb-3"></i>
                            <h5>Nettoyage</h5>
                            <p>Apprenez à nettoyer votre PC physiquement et numériquement</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="card-body">
                            <i class="fas fa-tachometer-alt fa-3x text-success mb-3"></i>
                            <h5>Optimisation</h5>
                            <p>Améliorez les performances de votre ordinateur</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="card-body">
                            <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                            <h5>Sécurité</h5>
                            <p>Protégez votre système contre les menaces</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp animate__delay-3s">
                        <div class="card-body">
                            <i class="fas fa-tools fa-3x text-info mb-3"></i>
                            <h5>Réparation</h5>
                            <p>Résolvez les problèmes courants de votre PC</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
<?php include 'includes/footer.php';?>
</html>
