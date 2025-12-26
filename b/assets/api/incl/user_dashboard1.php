<?php
// -------------------- AFFICHAGE DES ERREURS --------------------
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// -------------------- INCLUSIONS --------------------
session_start();
require_once '_bdn08.php';      // PDO $pdo
require_once __DIR__ . '/../fonctions/classe_users.php';   

// -------------------- PROTECTION --------------------
if (!isset($_SESSION['uid'])) {
    header("Location: register.php"); // redirection si pas connecté
    exit;
}

// -------------------- OBJET UTILISATEUR --------------------
$utilisateur = new Utilisateur($pdo);
$message = "";

// -------------------- TRAITEMENT FORMULAIRE AVATAR --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avatar_link'])) {
    $avatar = trim($_POST['avatar_link']);

    if (!filter_var($avatar, FILTER_VALIDATE_URL)) {
        $message = "Lien de l’avatar invalide";
    } else {
        if ($utilisateur->changerPhoto($_SESSION['uid'], $avatar)) {
            $message = "Photo mise à jour avec succès";
        } else {
            $message = "Erreur lors de la mise à jour de la photo";
        }
    }
}

/*
https://i.pravatar.cc/150?img=1

https://i.pravatar.cc/150?img=2

https://i.pravatar.cc/150?img=3

https://i.pravatar.cc/150?img=4

https://i.pravatar.cc/150?img=5


*/

// -------------------- RÉCUPÉRATION INFO UTILISATEUR --------------------
$user = $utilisateur->getUtilisateur($_SESSION['uid']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }

        .box {
            max-width: 550px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .2);
        }

        .avatar {
            display: block;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px auto;
        }
    </style>
</head>

<body>

    <div class="box">
        <h3 class="text-center mb-4">BIENVENUE <?= htmlspecialchars((string)($user['nom1'] ?? '')) ?></h3>

        <!-- AVATAR -->
        <?php if (!empty($user['avtrlnk'])): ?>
            <img src="<?= htmlspecialchars((string)$user['avtrlnk']) ?>" alt="Avatar" class="avatar">
        <?php else: ?>
            <img src="https://via.placeholder.com/120" alt="Avatar" class="avatar">
        <?php endif; ?>

        <!-- MESSAGE -->
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars((string)$message) ?></div>
        <?php endif; ?>

        <!-- FORMULAIRE AVATAR -->
        <form method="post">
            <label class="form-label">Changer le lien de votre avatar</label>
            <input type="url" name="avatar_link" class="form-control mb-3"
                placeholder="https://exemple.com/photo.jpg" required>
            <button class="btn btn-primary w-100">Mettre à jour la photo</button>
        </form>

        <hr>

        <!-- INFO UTILISATEUR -->
        <h5>Informations personnelles :</h5>
        <ul class="list-group mb-3">
            <li class="list-group-item">
                <strong>Nom complet :</strong>
                <?= htmlspecialchars((string)($user['nom1'] ?? '') . ' ' . (string)($user['nom2'] ?? '')) ?>
            </li>
            <li class="list-group-item">
                <strong>Email :</strong>
                <?= htmlspecialchars((string)($user['mail'] ?? '')) ?>
            </li>
            <li class="list-group-item">
                <strong>Téléphone :</strong>
                <?= htmlspecialchars((string)($user['phon'] ?? '')) ?>
            </li>
            <li class="list-group-item">
                <strong>Pays :</strong>
                <?= htmlspecialchars((string)($user['pys'] ?? '')) ?>
            </li>
        </ul>

        <a href="logout.php" class="btn btn-danger w-100">Déconnexion</a>
    </div>

</body>

</html>
