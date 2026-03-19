<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
  header('Location: login.php');
  exit;
}
require_once '../config/database.php';

// Vérification de l'authentification
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Récupération des messages
$stmt = $pdo->prepare("SELECT * FROM messages ORDER BY created_at DESC");
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des articles
$stmt = $pdo->prepare("SELECT * FROM articles ORDER BY date_creation DESC");
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Valider et nettoyer les données
    $titre = isset($_POST["titre"]) ? $_POST["titre"] : '';
    $contenu = isset($_POST["contenu"]) ? $_POST["contenu"] : '';
    $categorie = isset($_POST["categorie"]) ? $_POST["categorie"] : '';
    
$sql="INSERT INTO articles (titre,contenu,categorie) VALUES(:titre,:contenu,:categorie)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':titre'=> $titre,
    ':contenu'=> $contenu,
    ':categorie'=> $categorie
]);
echo "<div class='alert alert-success text-center mt-3'>✅ Article soumis avec succès !</div>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Maintenance PC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-cog"></i> Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../index.php"><i class="fas fa-home"></i> Site</a>
                <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="text-center mb-4">Panneau d'Administration</h1>
        
        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-envelope"></i> Messages</h5>
                        <h3><?= count($messages) ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-file-alt"></i> Articles</h5>
                        <h3><?= count($articles) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglets -->
        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="messages-tab" data-bs-toggle="tab" data-bs-target="#messages" type="button">
                    <i class="fas fa-envelope"></i> Messages
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="articles-tab" data-bs-toggle="tab" data-bs-target="#articles" type="button">
                    <i class="fas fa-file-alt"></i> Articles
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="new-article-tab" data-bs-toggle="tab" data-bs-target="#new-article" type="button">
                    <i class="fas fa-plus"></i> Nouvel Article
                </button>
            </li>
        </ul>

        <div class="tab-content" id="adminTabContent">
            <!-- Messages -->
            <div class="tab-pane fade show active" id="messages" role="tabpanel">
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></td>
                                <td><?= htmlspecialchars($message['name']) ?></td>
                                <td><?= htmlspecialchars($message['email']) ?></td>
                                <td><?= htmlspecialchars(substr($message['message'], 0, 50)) ?>...</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="replyToMessage('<?= $message['email'] ?>', '<?= $message['name'] ?>', <?= $message['id'] ?>)">
                                        <i class="fas fa-reply"></i> Répondre
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Articles -->
            <div class="tab-pane fade" id="articles" role="tabpanel">
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Date</th>
                                <th>Categorie</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                            <tr>
                                <td><?= htmlspecialchars($article['titre']) ?></td>
                                <td><?= htmlspecialchars($article['categorie']) ?></td>
                                <td><?= date('d/m/Y', strtotime($article['date_creation'])) ?></td>
                                <td>
                                    <a href="edit-article.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="deleteArticle(<?= $article['id'] ?>)">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Nouvel Article -->
            <div class="tab-pane fade" id="new-article" role="tabpanel">
                <form  method="POST" class="mt-3">
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="titre" name="titre" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Contenu</label>
                        <textarea class="form-control" id="content" name="contenu" rows="10" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Catégorie</label>
                        <select class="form-control" id="category" name="categorie" required>
                            <option value="maintenance">Maintenance</option>
                            <option value="tutoriel">Tutoriel</option>
                            <option value="diagnostic">Diagnostic</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Publier l'article
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de réponse -->
    <div class="modal fade" id="replyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Répondre au message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="send-reply.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="messageId" name="message_id">
                        <div class="mb-3">
                            <label for="recipientEmail" class="form-label">Email du destinataire</label>
                            <input type="email" class="form-control" id="recipientEmail" name="recipient_email" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="recipientName" class="form-label">Nom du destinataire</label>
                            <input type="text" class="form-control" id="recipientName" name="recipient_name" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="replySubject" class="form-label">Objet</label>
                            <input type="text" class="form-control" id="replySubject" name="subject" value="Réponse à votre message">
                        </div>
                        <div class="mb-3">
                            <label for="replyMessage" class="form-label">Message</label>
                            <textarea class="form-control" id="replyMessage" name="message" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function replyToMessage(email, name, messageId) {
            document.getElementById('recipientEmail').value = email;
            document.getElementById('recipientName').value = name;
            document.getElementById('messageId').value = messageId;
            new bootstrap.Modal(document.getElementById('replyModal')).show();
        }

        function deleteArticle(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet article ?')) {
                window.location.href = 'delete-article.php?id=' + id;
            }
        }
    </script>
</body>
</html>
