<?php
require_once '../config/config.php';
require_once '../config/database.php';


/*if (!isset($_SESSION['user_id'])) {
    header('Location: ../admin/login.php');
    exit;
}*/

$plan = $_GET['plan'] ?? 'basic';
$pricing = require '../config/pricing.php';

if (!isset($pricing['subscriptions'][$plan])) {
    die('Plan invalide');
}

$planDetails = $pricing['subscriptions'][$plan];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - <?php echo $planDetails['name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Abonnement <?php echo $planDetails['name']; ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h2 class="text-primary"><?php echo $planDetails['price']; ?>€ <small class="text-muted">/ mois</small></h2>
                        </div>
                        
                        <ul class="list-group list-group-flush mb-4">
                            <?php foreach ($planDetails['features'] as $feature): ?>
                                <li class="list-group-item">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <?php echo $feature; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <form id="payment-form">
                            <div class="mb-3">
                                <label for="card-element" class="form-label">
                                    <strong>Informations de paiement</strong>
                                </label>
                                <div id="card-element" class="form-control p-3">
                                </div>
                                <div id="card-errors" role="alert" class="text-danger mt-2"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-lock me-2"></i>
                                Payer <?php echo $planDetails['price']; ?>€ par mois
                            </button>
                            
                            <p class="text-muted small text-center mt-3">
                                Annulation possible à tout moment
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const stripe = Stripe('pk_test_votre_cle_stripe_a_remplacer');
        const elements = stripe.elements();
        const cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#424770',
                    '::placeholder': {
                        color: '#aab7c4',
                    },
                },
            },
        });
        cardElement.mount('#card-element');

        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const {paymentMethod, error} = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            });

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
            } else {
                document.querySelector('button[type="submit"]').disabled = true;
                document.querySelector('button[type="submit"]').innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Traitement...';
                
                const response = await fetch('process-payment.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        payment_method: paymentMethod.id,
                        plan: '<?php echo $plan; ?>'
                    })
                });
                
                const result = await response.json();
                if (result.success) {
                    window.location.href = '../dashboard.php?success=1';
                } else {
                    document.getElementById('card-errors').textContent = result.error;
                    document.querySelector('button[type="submit"]').disabled = false;
                    document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-lock me-2"></i>Payer <?php echo $planDetails["price"]; ?>€ par mois';
                }
            }
        });
    </script>
</body>
</html>
