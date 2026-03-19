<?php
$page_title = "Contact - WebMaintenance";
include 'includes/header.php';

// Traitement du formulaire de contact
$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);
   $sql="INSERT INTO messages(name,email,subject,message) VALUES(:name,:email,:subjet,:message)"; 
   $smt=$pdo->prepare($sql);
   $smt->execute([
    ':name'=>$nom,
    ':email'=>$email,
    ':subjet'=>$sujet,
    ':message'=>$message
   ]);
    $message_sent = true;
}
?>
<div class="container mt-5 pt-5">
    <h1 class="text-center mb-5 animate__animated animate__fadeIn">Contactez-nous</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4 animate__animated animate__fadeInLeft">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-envelope"></i> Formulaire de Contact</h4>
                </div>
                <div class="card-body">
                    <?php if ($message_sent): ?>
                    <div class="alert alert-success animate__animated animate__fadeIn">
                        <i class="fas fa-check-circle"></i> Votre message a été envoyé avec succès !
                    </div>
                    <?php endif; ?>
                    
                    <form action="contact.php" method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom" class="form-label">Nom complet *</label>
                                <input type="text" class="form-control" id="nom" name="nom" required>
                                <div class="invalid-feedback">Veuillez entrer votre nom.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback">Veuillez entrer une adresse email valide.</div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="sujet" class="form-label">Sujet *</label>
                            <select class="form-select" id="sujet" name="sujet" required>
                                <option value="">Sélectionnez...</option>
                                <option value="Question générale">Question générale</option>
                                <option value="Problème technique">Problème technique</option>
                                <option value="suggestion">Suggestion</option>
                                <option value="partenariat">Partenariat</option>
                                <option value="autre">Autre</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un sujet.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            <div class="invalid-feedback">Veuillez entrer votre message.</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-info text-white">
                    <h4><i class="fas fa-map-marker-alt"></i> Nos Coordonnées</h4>
                </div>
                <div class="card-body">
                    <p><strong>WebMaintenance</strong></p>
                    <p>
                        <i class="fas fa-map-pin"></i>  Etoile Rouge<br>
                        Cotonou, Bénin
                    </p>
                    <p>
                        <i class="fas fa-phone"></i> +229 0157816564<br>
                        <i class="fas fa-envelope"></i> service@webmaintenance.com
                    </p>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-clock"></i> Horaires</h4>
                </div>
                <div class="card-body">
                    <p><strong>Support technique :</strong></p>
                    <ul class="list-unstyled">
                        <li>Lundi - Vendredi : 9h - 18h</li>
                        <li>Samedi : 10h - 16h</li>
                        <li>Dimanche : Fermé</li>
                    </ul>
                </div>
            </div>
            
            <div class="card mb-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-warning text-dark">
                    <h4><i class="fas fa-comments"></i> Support en ligne</h4>
                </div>
                <div class="card-body">
                    <p>Besoin d'aide immédiate ?</p>
                    <a href="#" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-headset"></i> Chat en direct
                    </a>
                    <a href="tel:+229 0157816564" class="btn btn-primary w-100">
                        <i class="fas fa-phone"></i> Appeler maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validation du formulaire
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>

<?php include 'includes/footer.php'; ?>
