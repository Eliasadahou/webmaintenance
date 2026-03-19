<?php
// Script de configuration initiale pour créer le premier admin
require_once '../config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Configuration Admin - Maintenance PC</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>
    <div class='container mt-5'>
        <div class='row justify-content-center'>
            <div class='col-md-6'>
                <div class='card'>
                    <div class='card-header'>
                        <h3 class='text-center'>Configuration Admin</h3>
                    </div>
                    <div class='card-body'>";

// Vérifier si la table admins existe
try {
    $pdo->query("SELECT 1 FROM admins LIMIT 1");
    
    // Compter les admins existants
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        echo "<div class='alert alert-info'>Un ou plusieurs administrateurs existent déjà.</div>";
        echo "<a href='login.php' class='btn btn-primary'>Se connecter</a>";
    } else {
        echo "<div class='alert alert-warning'>Aucun administrateur trouvé. Veuillez créer un compte admin.</div>";
        echo "<a href='register.php' class='btn btn-success'>Créer un compte admin</a>";
    }
} catch (PDOException $e) {
    // La table n'existe pas, la créer
    echo "<div class='alert alert-danger'>La table 'admins' n'existe pas. Création en cours...</div>";
    
    $sql = "CREATE TABLE IF NOT EXISTS `admins` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `email` varchar(100) NOT NULL,
        `password` varchar(255) NOT NULL,
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    try {
        $pdo->exec($sql);
        echo "<div class='alert alert-success'>Table 'admins' créée avec succès!</div>";
        echo "<a href='register.php' class='btn btn-success'>Créer un compte admin</a>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Erreur lors de la création de la table: " . $e->getMessage() . "</div>";
    }
}

echo "</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>";
?>
