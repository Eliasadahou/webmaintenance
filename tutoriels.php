<?php
$page_title = "Tutoriels - WebMaintenance";
include 'includes/header.php';

// Récupération des tutoriels depuis la base de données
try {
    $stmt = $pdo->prepare("SELECT * FROM articles  ORDER BY date_creation DESC");
    $stmt->execute();
    $tutoriels = $stmt->fetchAll();
} catch(PDOException $e) {
    $tutoriels = [];
}
?>
<div class="container mt-5 pt-5">
    <h1 class="text-center mb-5 animate__animated animate__fadeIn">Tutoriels</h1>
    
    <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <!-- Tutoriels vidéo intégrés -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 animate__animated animate__fadeInUp">
                                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                     class="card-img-top" alt="Nettoyage PC">
                                <div class="card-body">
                                    <h5 class="card-title">Nettoyage Physique du PC</h5>
                                    <p class="card-text">Apprenez à nettoyer votre ordinateur en toute sécurité avec notre guide vidéo complet.</p>
                                </div>
                                <div class="card-footer">
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/7nhgqX3zZ8c" 
                                                title="Nettoyage PC" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 animate__animated animate__fadeInUp">
                                <img src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                     class="card-img-top" alt="Installation SSD">
                                <div class="card-body">
                                    <h5 class="card-title">Installation d'un SSD</h5>
                                    <p class="card-text">Guide étape par étape pour installer un SSD et améliorer les performances de votre PC.</p>
                                </div>
                                <div class="card-footer">
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/3Yd3B4yXv8g" 
                                                title="Installation SSD" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 animate__animated animate__fadeInUp">
                                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                     class="card-img-top" alt="Optimisation Windows">
                                <div class="card-body">
                                    <h5 class="card-title">Optimisation Windows 10/11</h5>
                                    <p class="card-text">Techniques avancées pour optimiser les performances de Windows.</p>
                                </div>
                                <div class="card-footer">
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/1x0qZ2iKGZ4" 
                                                title="Optimisation Windows" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 animate__animated animate__fadeInUp">
                                <img src="https://images.unsplash.com/photo-1605379399642-870262d3d051?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                     class="card-img-top" alt="Suppression virus">
                                <div class="card-body">
                                    <h5 class="card-title">Suppression des Virus</h5>
                                    <p class="card-text">Méthodes efficaces pour détecter et éliminer les malwares de votre système.</p>
                                </div>
                                <div class="card-footer">
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/8x5VGZ4Z9dI" 
                                                title="Suppression virus" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($tutoriels)): ?>
                            <?php foreach ($tutoriels as $tutoriel): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 animate__animated animate__fadeInUp">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($tutoriel['titre']); ?></h5>
                                        <p class="card-text"><?php echo substr(htmlspecialchars($tutoriel['contenu']), 0, 150) . '...'; ?></p>
                                        <small class="text-muted"><?php echo date('d/m/Y', strtotime($tutoriel['date_creation'])); ?></small>
                                    </div>
                                    <div class="card-footer">
                                        <a href="tutoriel-detail.php?id=<?php echo $tutoriel['id']; ?>" class="btn btn-primary btn-sm">
                                            Lire la suite
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
        
        <div class="col-lg-4">
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-search"></i> Rechercher</h4>
                </div>
                <div class="card-body">
                    <form action="tutoriels.php" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="Rechercher un tutoriel...">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-tags"></i> Catégories</h4>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-desktop"></i> Windows
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-laptop"></i> Hardware
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-shield-alt"></i> Sécurité
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-tools"></i> Logiciels
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-warning text-dark">
                    <h4><i class="fas fa-fire"></i> Populaires</h4>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Nettoyer Windows 10</h6>
                                <small class="text-muted">3 min</small>
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Installer un SSD</h6>
                                <small class="text-muted">15 min</small>
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Supprimer les virus</h6>
                                <small class="text-muted">10 min</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
