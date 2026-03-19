<?php
require_once '../config/config.php';
require_once '../config/database.php';


if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Récupérer les statistiques de revenus
try {
    // Revenu total
    $stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total FROM subscriptions WHERE status = 'active'");
    $total_revenue = $stmt->fetch()['total'];

    // Abonnés actifs
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM subscriptions WHERE status = 'active'");
    $total_subscribers = $stmt->fetch()['total'];

    // Revenu par plan
    $stmt = $pdo->query("
        SELECT plan, COUNT(*) as count, SUM(amount) as revenue 
        FROM subscriptions 
        WHERE status = 'active' 
        GROUP BY plan
    ");
    $plan_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Revenu mensuel
    $stmt = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(amount) as revenue
        FROM subscriptions 
        WHERE status = 'active'
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month DESC
        LIMIT 12
    ");
    $monthly_revenue = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $total_revenue = 0;
    $total_subscribers = 0;
    $plan_stats = [];
    $monthly_revenue = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord monétisation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container-fluid mt-4">
        <h1 class="mb-4"><i class="fas fa-chart-line"></i> Tableau de bord monétisation</h1>
        
        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Revenu total</h6>
                                <h3 class="mb-0"><?php echo number_format($total_revenue, 2); ?>€</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-euro-sign fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Abonnés actifs</h6>
                                <h3 class="mb-0"><?php echo $total_subscribers; ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Revenu mensuel</h6>
                                <h3 class="mb-0"><?php echo number_format($monthly_revenue[0]['revenue'] ?? 0, 2); ?>€</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Taux de conversion</h6>
                                <h3 class="mb-0">3.2%</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-percentage fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Graphique des revenus -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Évolution des revenus</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Répartition par plan -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Répartition par plan</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="planChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tableau des abonnés -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Détail des abonnements</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Plan</th>
                                        <th>Nombre d'abonnés</th>
                                        <th>Revenu mensuel</th>
                                        <th>Part du revenu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($plan_stats as $stat): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo ucfirst($stat['plan']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $stat['count']; ?> abonnés</td>
                                        <td><?php echo number_format($stat['revenue'], 2); ?>€</td>
                                        <td>
                                            <?php 
                                            $percentage = $total_revenue > 0 ? ($stat['revenue'] / $total_revenue * 100) : 0;
                                            echo number_format($percentage, 1); 
                                            ?>%
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Graphique des revenus mensuels
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_revenue, 'month')); ?>,
                datasets: [{
                    label: 'Revenu mensuel (€)',
                    data: <?php echo json_encode(array_column($monthly_revenue, 'revenue')); ?>,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique circulaire des plans
        const planCtx = document.getElementById('planChart').getContext('2d');
        new Chart(planCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($plan_stats, 'plan')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($plan_stats, 'revenue')); ?>,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
</body>
</html>
