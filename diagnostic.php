<?php
$page_title = "Diagnostic - WebMaintenance";
include 'includes/header.php';
?>
<div class="container mt-5 pt-5">
    <h1 class="text-center mb-5 animate__animated animate__fadeIn">Diagnostic en Ligne</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4 animate__animated animate__fadeInLeft">
                <div class="card-header bg-info text-white">
                    <h3><i class="fas fa-stethoscope"></i> Diagnostic Rapide de votre PC</h3>
                </div>
                <div class="card-body">
                    <p class="lead">Utilisez notre outil de diagnostic pour identifier rapidement les problèmes de votre ordinateur.</p>
                    
                    <form id="diagnosticForm" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type de problème</label>
                                <select class="form-select" id="typeProbleme" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="lenteur">Lenteur générale</option>
                                    <option value="plantage">Plantages fréquents</option>
                                    <option value="internet">Problèmes internet</option>
                                    <option value="demarrage">Problèmes de démarrage</option>
                                    <option value="audio">Problèmes audio</option>
                                    <option value="video">Problèmes vidéo</option>
                                    <option value="peripherique">Problèmes de périphériques</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Système d'exploitation</label>
                                <select class="form-select" id="osSystem" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="windows11">Windows 11</option>
                                    <option value="windows10">Windows 10</option>
                                    <option value="windows8">Windows 8/8.1</option>
                                    <option value="windows7">Windows 7</option>
                                    <option value="linux">Linux</option>
                                    <option value="macos">macOS</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description du problème</label>
                            <textarea class="form-control" id="descriptionProbleme" rows="3" placeholder="Décrivez précisément votre problème..." required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Symptômes observés</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="symptome1">
                                <label class="form-check-label" for="symptome1">L'ordinateur est très lent</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="symptome2">
                                <label class="form-check-label" for="symptome2">Plantages fréquents</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="symptome3">
                                <label class="form-check-label" for="symptome3">Ventilateur bruyant</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="symptome4">
                                <label class="form-check-label" for="symptome4">Échauffement excessif</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search"></i> Lancer le diagnostic
                        </button>
                    </form>
                    
                    <div id="resultatDiagnostic" class="mt-4" style="display: none;">
                        <div class="alert alert-info">
                            <h5>Résultat du diagnostic :</h5>
                            <div id="suggestions"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-secondary text-white">
                    <h4><i class="fas fa-download"></i> Outils de Diagnostic Gratuits</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Windows</h6>
                            <ul>
                                <li><strong>Observateur d'événements :</strong> Analyse des erreurs système</li>
                                <li><strong>Gestionnaire des tâches :</strong> Performance et processus</li>
                                <li><strong>Chkdsk :</strong> Vérification du disque dur</li>
                                <li><strong>Sfc /scannow :</strong> Réparation des fichiers système</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Logiciels tiers</h6>
                            <ul>
                                <li><strong>HWiNFO :</strong> Informations système détaillées</li>
                                <li><strong>CrystalDiskInfo :</strong> État du disque dur</li>
                                <li><strong>MemTest86 :</strong> Test de la mémoire RAM</li>
                                <li><strong>Malwarebytes :</strong> Analyse antivirus</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-chart-line"></i> Statistiques de Diagnostic</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small>Problèmes les plus fréquents :</small>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-danger" style="width: 45%">Lenteur (45%)</div>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-warning" style="width: 30%">Plantages (30%)</div>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-info" style="width: 15%">Internet (15%)</div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 10%">Autres (10%)</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-lightbulb"></i> Conseils d'experts</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <strong>Avant de commencer :</strong>
                        <ul class="mb-0">
                            <li>Sauvegardez vos données importantes</li>
                            <li>Notez les erreurs exactes</li>
                            <li>Prenez des captures d'écran</li>
                            <li>Testez un élément à la fois</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-danger text-white">
                    <h4><i class="fas fa-exclamation-triangle"></i> Urgences</h4>
                </div>
                <div class="card-body">
                    <p><strong>Contactez-nous si :</strong></p>
                    <ul>
                        <li>Écran bleu répétitif</li>
                        <li>Échauffement excessif</li>
                        <li>Bruits anormaux</li>
                        <li>Perte de données</li>
                    </ul>
                    <a href="contact.php" class="btn btn-danger w-100">
                        <i class="fas fa-phone"></i> Urgence
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('diagnosticForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const typeProbleme = document.getElementById('typeProbleme').value;
    const osSystem = document.getElementById('osSystem').value;
    const description = document.getElementById('descriptionProbleme').value;
    
    let suggestions = '';
    
    switch(typeProbleme) {
        case 'lent':
            suggestions = `
                <h6>Solutions recommandées :</h6>
                <ul>
                    <li>Ouvrez le Gestionnaire des tâches (Ctrl+Shift+Esc)</li>
                    <li>Vérifiez les processus qui consomment le plus de ressources</li>
                    <li>Désactivez les programmes au démarrage</li>
                    <li>Exécutez un nettoyage de disque</li>
                    <li>Effectuez une analyse antivirus</li>
                </ul>
            `;
            break;
        case 'plantage':
            suggestions = `
                <h6>Solutions recommandées :</h6>
                <ul>
                    <li>Vérifiez la température du système avec HWiNFO</li>
                    <li>Testez la mémoire RAM avec MemTest86</li>
                    <li>Mettez à jour les pilotes de votre système</li>
                    <li>Vérifiez l'état du disque dur avec CrystalDiskInfo</li>
                </ul>
            `;
            break;
        case 'internet':
            suggestions = `
                <h6>Solutions recommandées :</h6>
                <ul>
                    <li>Redémarrez votre routeur/modem</li>
                    <li>Vérifiez les paramètres DNS (8.8.8.8, 1.1.1.1)</li>
                    <li>Mettez à jour les pilotes réseau</li>
                    <li>Désactivez temporairement le pare-feu</li>
                </ul>
            `;
            break;
        default:
            suggestions = '<p>Consultez nos tutoriels ou contactez-nous pour une assistance personnalisée.</p>';
    }
    
    document.getElementById('suggestions').innerHTML = suggestions;
    document.getElementById('resultatDiagnostic').style.display = 'block';
});
</script>

<?php include 'includes/footer.php'; ?>
