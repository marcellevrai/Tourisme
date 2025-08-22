<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion Visiteur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }

    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    .login-box h2 {
      margin-bottom: 20px;
      font-weight: bold;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #007bff;
    }

    .register-link {
      margin-top: 15px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <h2 class="text-center">Connexion</h2>

      <form method="POST" action="{{ route('visiteur.login') }}">
        @csrf

        @if($errors->any())
          <div class="alert alert-danger">
            {{ $errors->first() }}
          </div>
        @endif

        <div class="mb-3">
          <label for="email" class="form-label">Adresse Email</label>
          <input type="email" name="email" id="email" class="form-control" required placeholder="Entrez votre email">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" id="password" class="form-control" required placeholder="Votre mot de passe">
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Se connecter</button>
        </div>
      </form>

      <div class="register-link">
        <p>Pas encore inscrit ? <a href="{{ route('visiteur.register') }}">Créer un compte</a></p>
      </div>
    </div>
  </div>
</body>
</html>
