<?php

/*
$host = 'localhost'; $db   = 'dx_dbz01'; $user = 'jnw';
$pass = 'New _p4ss'; $charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options); 
} catch (PDOException $e) {
    die("<p style='color:red;'>Erreur de connexion : " . $e->getMessage() . "</p>");
}
*/
/*
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['fname']);
    $prenom = trim($_POST['lname']);
    $motDePasse = trim($_POST['password']);

    if (strlen($motDePasse) < 8) {
        echo "<span style='color:red;'>Mot de passe trop court. Minimum 8 caractères.</span>";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom = ? AND prenom = ?");
    $stmt->execute([$nom, $prenom]);
    $userExist = $stmt->fetch();
    

    if ($userExist) {
        if (password_verify($motDePasse, $userExist['motdepasse'])) {
            echo "<span style='color:green;'>Bonjour $prenom $nom, vous êtes connecté avec succès !</span>";
        } else {
            echo "<span style='color:red;'>Mot de passe incorrect.</span>";
        }
    } else {
        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, motdepasse) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prenom, $motDePasseHache]);
        echo "<span style='color:green;'>Utilisateur $prenom $nom enregistré avec succès !</span>";
    }
    
}
*/
?>

