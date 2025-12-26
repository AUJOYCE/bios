<?php
session_start();
require_once '_bdn08.php'; // connexion PDO : $pdo

$message = "";

/*
|--------------------------------------------------------------------------
| TRAITEMENT INSCRIPTION
|--------------------------------------------------------------------------
*/
if (isset($_POST['action']) && $_POST['action'] === 'register') {

    $nom1   = trim($_POST['nom1'] ?? '');
    $nom2   = trim($_POST['nom2'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['telephone'] ?? '');
    $genre  = $_POST['genre'] ?? '';
    $dnaiss = $_POST['date_naissance'] ?? '';
    $password = $_POST['password'] ?? '';

    if (strlen($password) < 8) {
        $message = "Mot de passe trop court (8 caractères minimum)";
    } else {

        // Vérifier email existant
        $check = $pdo->prepare("SELECT id FROM abnywny WHERE mail = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "Cet email existe déjà";
        } else {

            $akbg   = password_hash($password, PASSWORD_DEFAULT); // mot de passe
            $gndr   = ($genre === 'Homme') ? 1 : 2;
            $dnaiss = strtotime($dnaiss);

            $uid = uniqid("U");
            $kd  = strtoupper(substr(md5(uniqid()), 0, 10));

            $sql = "INSERT INTO abnywny
            (kd, tm, stt, st2, uid, nom1, nom2, dnaiss, mail, phon, gndr, akbg)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $kd,
                time(),   // tm
                4785,     // stt
                9685,     // st2
                $uid,
                $nom1,
                $nom2,
                $dnaiss,
                $email,
                $phone,
                $gndr,
                $akbg
            ]);

            // Connexion automatique après inscription
            $_SESSION['uid']  = $uid;
            $_SESSION['mail'] = $email;
            $_SESSION['nom1'] = $nom1;
            $_SESSION['nom2'] = $nom2;

            header("Location: user_dashboard.php");
            exit;
        }
    }
}

/*
|--------------------------------------------------------------------------
| TRAITEMENT CONNEXION
|--------------------------------------------------------------------------
*/
if (isset($_POST['action']) && $_POST['action'] === 'login') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM abnywny WHERE mail = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['akbg'])) {

        $_SESSION['uid']  = $user['uid'];
        $_SESSION['mail'] = $user['mail'];
        $_SESSION['nom1'] = $user['nom1'];
        $_SESSION['nom2'] = $user['nom2'];

        header("Location: user_dashboard1.php");
        exit;
    } else {
        $message = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Authentification</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f6f9; }
.box { max-width:520px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,.15); }
</style>
</head>

<body>

<div class="box">
    <h4 class="text-center mb-3">Inscription</h4>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- INSCRIPTION -->
    <form method="post" class="mb-4">
        <input type="hidden" name="action" value="register">

        <input name="nom1" class="form-control mb-2" placeholder="Nom" required>
        <input name="nom2" class="form-control mb-2" placeholder="Prénom" required>
        <input type="date" name="date_naissance" class="form-control mb-2" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

        <select name="genre" class="form-control mb-2" required>
            <option value="">Genre</option>
            <option>Homme</option>
            <option>Femme</option>
        </select>

        <input name="telephone" class="form-control mb-2" placeholder="Téléphone">
        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe (8 caractères min)" required>

        <button class="btn btn-primary w-100">Créer le compte</button>
    </form>

    <hr>

    <!-- CONNEXION -->
    <h4 class="text-center mb-3">Connexion</h4>

    <form method="post">
        <input type="hidden" name="action" value="login">

        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>

        <button class="btn btn-success w-100">Se connecter</button>
    </form>
</div>

</body>
</html>
