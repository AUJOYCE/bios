<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '_bdn08.php'; // $pdo

$registerMessage = "";
$loginMessage    = "";

// -------------------- INSCRIPTION --------------------
if (isset($_POST['register'])) {
    $nom1     = trim($_POST['nom1'] ?? '');
    $nom2     = trim($_POST['nom2'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nom1) || empty($nom2) || empty($email) || empty($password)) {
        $registerMessage = "Veuillez remplir tous les champs.";
    } elseif (strlen($password) < 8) {
        $registerMessage = "Mot de passe trop court (8 caractères minimum).";
    } else {
        try {
            $check = $pdo->prepare("SELECT uid FROM abnywny WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) {
                $registerMessage = "Cet email existe déjà.";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO abnywny (nom1, nom2, email, password) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nom1, $nom2, $email, $password_hash]);

                $_SESSION['uid']   = $pdo->lastInsertId();
                $_SESSION['nom1']  = $nom1;
                $_SESSION['nom2']  = $nom2;
                $_SESSION['email'] = $email;
                $_SESSION['role']  = 'utilisateur';

                header("Location: user_dashboard.php");
                exit;
            }
        } catch (PDOException $e) {
            $registerMessage = "Erreur serveur : " . $e->getMessage();
        }
    }
}

// -------------------- CONNEXION --------------------
if (isset($_POST['login'])) {
    $nom1     = trim($_POST['fname'] ?? '');
    $nom2     = trim($_POST['lname'] ?? '');
    $password = trim($_POST['pass'] ?? '');

    if (empty($nom1) || empty($nom2) || empty($password)) {
        $loginMessage = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM abnywny WHERE nom1 = ? AND nom2 = ?");
        $stmt->execute([$nom1, $nom2]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['uid']   = $user['uid'];
            $_SESSION['nom1']  = $user['nom1'];
            $_SESSION['nom2']  = $user['nom2'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role']  = 'utilisateur';

            header("Location: user_dashboard.php");
            exit;
        } else {
            $loginMessage = "Nom, prénom ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion / Inscription</title>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: sans-serif; background:#f6f7fb; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
.container { background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.08); width:350px; }
.tabs { display:flex; justify-content:space-around; margin-top:20px; cursor:pointer; }
.tabs div { padding:10px 20px; border-radius:8px; transition:0.3s; }
.tabs .active { background:#2b6cb0; color:#fff; }
form { display:none; }
form.active { display:block; }
input[type=text], input[type=email], input[type=password] { width:100%; padding:10px; margin-bottom:15px; border:1px solid #e5e7eb; border-radius:8px; }
input:focus { border-color:#2b6cb0; outline:none; box-shadow:0 0 0 4px rgba(43,108,176,0.1);}
button { width:100%; padding:12px; background:#2b6cb0; color:#fff; border:none; border-radius:10px; cursor:pointer; }
button:hover { background:#234d7a; }
.alert { color:red; text-align:center; margin-bottom:15px; }
.password-container { position:relative; }
.password-container i { position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888; transition:0.3s; }
</style>
</head>
<body>
<div class="container">

  <!-- Formulaire Connexion -->
  <form method="post" id="loginForm" class="active">
    <h2>Connexion</h2>
    <?php if ($loginMessage): ?><div class="alert"><?=htmlspecialchars($loginMessage)?></div><?php endif; ?>
    <input type="text" name="fname" placeholder="Nom" required>
    <input type="text" name="lname" placeholder="Prénom" required>
    <div class="password-container">
      <input type="password" id="loginPass" name="pass" placeholder="Mot de passe" required>
      <i id="toggleLoginPass" class="fa-solid fa-eye"></i>
    </div>
    <button type="submit" name="login">Se connecter</button>
  </form>

  <!-- Formulaire Inscription -->
  <form method="post" id="registerForm">
    <h2>Inscription</h2>
    <?php if ($registerMessage): ?><div class="alert"><?=htmlspecialchars($registerMessage)?></div><?php endif; ?>
    <input type="text" name="nom1" placeholder="Nom" required>
    <input type="text" name="nom2" placeholder="Prénom" required>
    <input type="email" name="email" placeholder="Email" required>
    <div class="password-container">
      <input type="password" id="regPass" name="password" placeholder="Mot de passe (min 8 caractères)" required>
      <i id="toggleRegPass" class="fa-solid fa-eye"></i>
    </div>
    <button type="submit" name="register">S'inscrire</button>
  </form>

  <!-- Onglets en bas -->
  <div class="tabs">
    <div id="tabLogin" class="active">Connexion</div>
    <div id="tabRegister">Inscription</div>
  </div>

</div>

<script>
$(document).ready(function(){
    // Bascule entre onglets
    $('#tabLogin').click(function(){
        $(this).addClass('active'); $('#tabRegister').removeClass('active');
        $('#loginForm').addClass('active'); $('#registerForm').removeClass('active');
    });
    $('#tabRegister').click(function(){
        $(this).addClass('active'); $('#tabLogin').removeClass('active');
        $('#registerForm').addClass('active'); $('#loginForm').removeClass('active');
    });

    // Afficher / masquer mots de passe
    $('#toggleLoginPass').click(function(){
        let f = $('#loginPass'); let type = f.attr('type') === 'password' ? 'text' : 'password';
        f.attr('type', type); $(this).toggleClass('fa-eye fa-eye-slash');
    });
    $('#toggleRegPass').click(function(){
        let f = $('#regPass'); let type = f.attr('type') === 'password' ? 'text' : 'password';
        f.attr('type', type); $(this).toggleClass('fa-eye fa-eye-slash');
    });
});
</script>
</body>
</html>
