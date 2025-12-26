<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>S'authentifier</title>

  <!-- Inclure jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

  <!-- Inclure FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* Inclure box-sizing pour éviter débordement */
    *, *::before, *::after {
      box-sizing: border-box;
    }

    body {
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial;
      background: #f6f7fb;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }

    .card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      margin-top: 0;
      margin-bottom: 20px;
      color: #2b6cb0;
      text-align: center;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 16px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      font-size: 0.95rem;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #2b6cb0;
      outline: none;
      box-shadow: 0 0 0 4px rgba(43,108,176,0.1);
    }

    button {
      width: 100%;
      padding: 12px;
      background: #2b6cb0;
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      cursor: pointer;
    }

    button:hover {
      background: #234d7a;
    }

    .note {
      font-size: 0.85rem;
      color: #6b7280;
      margin-top: 10px;
      text-align: center;
    }

    /* Conteneur du mot de passe avec icône */
    .password-container {
      position: relative;
      width: 100%;
      margin-bottom: 16px;
    }

    .password-container input {
      width: 100%;
      padding-right: 40px; /* espace pour l’icône */
    }

    .password-container i {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #888;
      transition: color 0.3s;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>S'AUTHENTIFIER</h2>
    <form action="login.php" method="post">
      <label for="fname">Nom :</label>
      <input type="text" id="fname" name="fname" placeholder="Entrez votre nom" required>

      <label for="lname">Prénom :</label>
      <input type="text" id="lname" name="lname" placeholder="Entrez votre prénom" required>

      <label for="password">Mot de passe :</label>
      <div class="password-container">
        <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
        <i id="togglePassword" class="fa-solid fa-eye"></i>
      </div>

      <button type="submit">Se connecter</button>
      <p class="note">Mot de passe doit contenir au moins 8 caractères</p>
    </form>
  </div>

  <script>
    $(document).ready(function(){
        $('#togglePassword').click(function(){
            let passwordField = $('#password');
            let type = passwordField.attr('type') === 'password' ? 'text' : 'password';
            passwordField.attr('type', type);

            // Alterner l’icône œil / œil barré
            $(this).toggleClass('fa-eye fa-eye-slash');

            // Changer la couleur de l’icône
            $(this).css('color', type === 'password' ? '#888' : '#2b6cb0');
        });
    });
  </script>
</body>
</html>

