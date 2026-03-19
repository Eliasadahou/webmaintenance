<?php
$page_title = "Maintenance Corrective - WebMaintenance";
include 'includes/header.php';
?>
<div class="container mt-5 pt-5">
    <h1 class="text-center mb-5 animate__animated animate__fadeIn">Maintenance Corrective</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4 animate__animated animate__fadeInLeft">
                <div class="card-header bg-danger text-white">
                    <h3><i class="fas fa-wrench"></i> Guide de Maintenance Corrective</h3>
                </div>
                <div class="card-body">
                    <p class="lead">La maintenance corrective intervient lorsqu'un problème est détecté sur votre ordinateur.</p>
                    
                    <h4 class="mt-4">Problèmes Courants et Solutions</h4>
                    
                    <div class="accordion" id="problemesAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#lent">
                                    <i class="fas fa-turtle text-warning"></i> &nbsp; Ordinateur Lent
                                </button>
                            </h2>
                            <div id="lent" class="accordion-collapse collapse show" data-bs-parent="#problemesAccordion">
                                <div class="accordion-body">
                                    <h6>Solutions :</h6>
                                    <ul>
                                        <li>Vérifiez l'utilisation du processeur et de la RAM</li>
                                        <li>Désactivez les programmes inutiles au démarrage</li>
                                        <li>Nettoyez le disque dur</li>
                                        <li>Effectuez une analyse antivirus</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#plantage">
                                    <i class="fas fa-exclamation-triangle text-danger"></i> &nbsp; Plantages Fréquents
                                </button>
                            </h2>
                            <div id="plantage" class="accordion-collapse collapse" data-bs-parent="#problemesAccordion">
                                <div class="accordion-body">
                                    <h6>Solutions :</h6>
                                    <ul>
                                        <li>Vérifiez la température du système</li>
                                        <li>Testez la mémoire RAM</li>
                                        <li>Mettez à jour les pilotes</li>
                                        <li>Vérifiez l'état du disque dur</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#internet">
                                    <i class="fas fa-wifi text-info"></i> &nbsp; Problèmes Internet
                                </button>
                            </h2>
                            <div id="internet" class="accordion-collapse collapse" data-bs-parent="#problemesAccordion">
                                <div class="accordion-body">
                                    <h6>Solutions :</h6>
                                    <ul>
                                        <li>Redémarrez le routeur</li>
                                        <li>Vérifiez les paramètres DNS</li>
                                        <li>Mettez à jour les pilotes réseau</li>
                                        <li>Désactivez le pare-feu temporairement</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-warning text-dark">
                    <h4><i class="fas fa-tools"></i> Outils de Diagnostic</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Windows</h6>
                            <ul>
                                <li>Observateur d'événements</li>
                                <li>Gestionnaire des tâches</li>
                                <li>Moniteur de ressources</li>
                                <li>Chkdsk</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Logiciels tiers</h6>
                            <ul>
                                <li>HWiNFO (température)</li>
                                <li>CrystalDiskInfo (disque dur)</li>
                                <li>MemTest86 (RAM)</li>
                                <li>GPU-Z (carte graphique)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-info text-white">
                    <h4><i class="fas fa-question-circle"></i> Diagnostic Rapide</h4>
                </div>
                <div class="card-body">
                    <form id="diagnosticForm">
                        <div class="mb-3">
                            <label class="form-label">Quel est votre problème ?</label>
                            <select class="form-select" id="problemeSelect">
                                <option value="">Sélectionnez...</option>
                                <option value="lent">Lenteur</option>
                                <option value="plantage">Plantages</option>
                                <option value="internet">Internet</option>
                                <option value="demarrage">Démarrage</option>
                                <option value="son">Audio</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-primary w-100" onclick="afficherSolution()">
                            <i class="fas fa-search"></i> Trouver une solution
                        </button>
                    </form>
                    <div id="solution" class="mt-3" style="display: none;">
                        <div class="alert alert-info">
                            <h6>Solution suggérée :</h6>
                            <p id="solutionText"></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-phone"></i> Besoin d'aide ?</h4>
                </div>
                <div class="card-body">
                    <p>Si vous ne trouvez pas de solution, contactez nos experts.</p>
                    <a href="contact.php" class="btn btn-success w-100">
                        <i class="fas fa-envelope"></i> Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function afficherSolution() {
    const probleme = document.getElementById('problemeSelect').value;
    const solution = document.getElementById('solution');
    const solutionText = document.getElementById('solutionText');
    
    const solutions = {
        'lent': 'Vérifiez l\'utilisation CPU/RAM, nettoyez les fichiers temporaires et désactivez les programmes au démarrage.',
        'plantage': 'Testez la mémoire RAM, vérifiez la température et mettez à jour les pilotes.',
        'internet': 'Redémarrez votre routeur, vérifiez les paramètres DNS et mettez à jour les pilotes réseau.',
        'demarrage': 'Utilisez l\'outil de réparation de démarrage Windows ou vérifiez l\'état du disque dur.',
        'son': 'Vérifiez les pilotes audio, les paramètres de volume et les connexions physiques.'
    };
    
    if (probleme && solutions[probleme]) {
        solutionText.textContent = solutions[probleme];
        solution.style.display = 'block';
    } else {
        solution.style.display = 'none';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
