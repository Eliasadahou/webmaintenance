<?php
require_once 'config/database.php';
include 'includes/header.php';
?>
<div class="container mt-5 pt-5">
    <h1 class="text-center mb-5 animate__animated animate__fadeIn">Maintenance Préventive</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4 animate__animated animate__fadeInLeft">
                <div class="card-header bg-primary text-white">
                    <h3><i class="fas fa-shield-alt"></i> Guide Complet de Maintenance Préventive</h3>
                </div>
                <div class="card-body">
                    <p class="lead">La maintenance préventive est essentielle pour prolonger la durée de vie de votre ordinateur et éviter les pannes.</p>
                    
                    <!-- Vidéo de démonstration en français -->
                    <div class="ratio ratio-16x9 mb-4">
                        <iframe src="https://www.youtube.com/embed/8YbF_bH1GfE" 
                                title="Comment nettoyer son PC - Guide complet en français" 
                                allowfullscreen></iframe>
                    </div>
                    
                    <h4 class="mt-4">1. Nettoyage Physique</h4>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <img src="data:image/jpeg;base64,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" 
                                 alt="Nettoyage PC - Maintenance physique" class="img-fluid rounded mb-2" 
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDYwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI2MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0zMDAgMTUwQzMzMS41IDE1MCAzNTUgMTI2LjUgMzU1IDk1QzM1NSA2My41IDMzMS41IDQwIDMwMCA0MEMyNjguNSA0MCAyNDUgNjMuNSAyNDUgOTVDMjQ1IDEyNi41IDI2OC41IDE1MCAzMDAgMTUwWiIgZmlsbD0iIzlDQTNBRiIvPgo8cGF0aCBkPSJNMjUwIDIwMEgyNzVWMzAwSDI1MFYyMDBaIiBmaWxsPSIjOUNBM0FGIi8+CjxwYXRoIGQ9Ik0zMjUgMjAwSDM1MFYzMDBIMzI1VjIwMFoiIGZpbGw9IiM5Q0EzQUYiLz4KPHBhdGggZD0iTTI1MCAyNzVIMzUwIiBzdHJva2U9IiM5Q0EzQUYiIHN0cm9rZS13aWR0aD0iMjUiLz4KPHN2Zz4K'"
                                 style="max-width: 100%; height: auto;">
                        </div>
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Dépoussiérage :</strong> Nettoyez les composants internes avec de l'air comprimé</li>
                                <li><strong>Clavier :</strong> Utilisez des lingettes désinfectantes</li>
                                <li><strong>Écran :</strong> Nettoyez avec un chiffon microfibre</li>
                            </ul>
                        </div>
                    </div>
                    
                    <h4 class="mt-4">2. Maintenance Logicielle</h4>
                    <ul>
                        <li><strong>Mise à jour :</strong> Gardez votre système et logiciels à jour</li>
                        <li><strong>Antivirus :</strong> Effectuez des analyses régulières</li>
                        <li><strong>Nettoyage :</strong> Supprimez les fichiers temporaires</li>
                    </ul>
                    
                    <h4 class="mt-4">3. Optimisation des Performances</h4>
                    <ul>
                        <li><strong>Défragmentation :</strong> Pour les disques HDD uniquement</li>
                        <li><strong>Gestion des programmes :</strong> Désactivez les programmes au démarrage</li>
                        <li><strong>Espace disque :</strong> Maintenez au moins 15% d'espace libre</li>
                    </ul>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-calendar-check"></i> Calendrier de Maintenance</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tâche</th>
                                    <th>Fréquence</th>
                                    <th>Durée estimée</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nettoyage physique</td>
                                    <td>Mensuelle</td>
                                    <td>30 minutes</td>
                                </tr>
                                <tr>
                                    <td>Mise à jour logiciels</td>
                                    <td>Hebdomadaire</td>
                                    <td>15 minutes</td>
                                </tr>
                                <tr>
                                    <td>Analyse antivirus</td>
                                    <td>Hebdomadaire</td>
                                    <td>1 heure</td>
                                </tr>
                                <tr>
                                    <td>Sauvegarde données</td>
                                    <td>Quotidienne</td>
                                    <td>10 minutes</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-warning text-dark">
                    <h4><i class="fas fa-lightbulb"></i> Conseils Rapides</h4>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-thermometer-half text-danger"></i> Surveillez la température
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-battery-three-quarters text-success"></i> Gérez l'alimentation
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-hdd text-info"></i> Vérifiez l'état du disque
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-info text-white">
                    <h4><i class="fas fa-download"></i> Outils Gratuits</h4>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success"></i> CCleaner</li>
                        <li><i class="fas fa-check text-success"></i> Malwarebytes</li>
                        <li><i class="fas fa-check text-success"></i> CrystalDiskInfo</li>
                        <li><i class="fas fa-check text-success"></i> HWMonitor</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
