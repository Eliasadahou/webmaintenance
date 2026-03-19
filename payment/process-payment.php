<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../vendor/autoload.php';

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

header('Content-Type: application/json');

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['payment_method']) || !isset($data['plan'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    $plan = $data['plan'];
    $pricing = require '../config/pricing.php';
    
    if (!isset($pricing['subscriptions'][$plan])) {
        throw new Exception('Plan invalide');
    }
    
    $amount = $pricing['subscriptions'][$plan]['price'] * 100; // Convertir en centimes
    $plan_name = $pricing['subscriptions'][$plan]['name'];
    
    // Récupérer les infos de l'utilisateur
    $stmt = $pdo->prepare("SELECT email, username FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        throw new Exception('Utilisateur non trouvé');
    }
    
    // Créer le client Stripe s'il n'existe pas
    $stmt = $pdo->prepare("SELECT stripe_customer_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$result['stripe_customer_id']) {
        $customer = \Stripe\Customer::create([
            'email' => $user['email'],
            'name' => $user['username'],
            'payment_method' => $data['payment_method'],
            'invoice_settings' => [
                'default_payment_method' => $data['payment_method']
            ]
        ]);
        
        $stripe_customer_id = $customer->id;
        
        // Sauvegarder le customer_id
        $stmt = $pdo->prepare("UPDATE users SET stripe_customer_id = ? WHERE id = ?");
        $stmt->execute([$stripe_customer_id, $user_id]);
    } else {
        $stripe_customer_id = $result['stripe_customer_id'];
    }
    
    // Créer l'abonnement Stripe
    $subscription = \Stripe\Subscription::create([
        'customer' => $stripe_customer_id,
        'items' => [[
            'price_data' => [
                'currency' => 'eur',
                'product_data' => [
                    'name' => 'WebMaintenance - ' . $plan_name,
                ],
                'unit_amount' => $amount,
                'recurring' => [
                    'interval' => 'month',
                ],
            ],
        ]],
        'payment_behavior' => 'default_incomplete',
        'payment_settings' => ['save_default_payment_method' => 'on_subscription'],
        'expand' => ['latest_invoice.payment_intent'],
    ]);
    
    // Enregistrer l'abonnement en base
    $stmt = $pdo->prepare("
        INSERT INTO subscriptions (user_id, plan, amount, status, stripe_subscription_id) 
        VALUES (?, ?, ?, 'active', ?)
    ");
    $stmt->execute([$user_id, $plan, $amount/100, $subscription->id]);
    
    // Mettre à jour le plan de l'utilisateur
    $end_date = date('Y-m-d', strtotime('+1 month'));
    $stmt = $pdo->prepare("
        UPDATE users 
        SET subscription_plan = ?, subscription_end_date = ?, subscription_status = 'active' 
        WHERE id = ?
    ");
    $stmt->execute([$plan, $end_date, $user_id]);
    
    echo json_encode([
        'success' => true, 
        'subscriptionId' => $subscription->id,
        'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret
    ]);
    
} catch (\Stripe\Exception\ApiErrorException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
