<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }

    .register-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .register-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    .register-box h2 {
      margin-bottom: 20px;
      font-weight: bold;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #007bff;
    }

    .login-link {
      margin-top: 15px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="register-box">
      <h2 class="text-center">Créer un compte Visiteur</h2>

      <form method="POST" action="{{ route('visiteur.register') }}">
        @csrf

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="mb-3">
          <label for="name" class="form-label">Nom complet</label>
          <input type="text" name="name" id="name" class="form-control" placeholder="Entrez votre nom" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Adresse Email</label>
          <input type="email" name="email" id="email" class="form-control" placeholder="Entrez votre email" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" id="password" class="form-control" placeholder="Choisissez un mot de passe" required>
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
          <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirmez le mot de passe" required>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-success">S'inscrire</button>
        </div>
      </form>

      <div class="login-link">
        <p>Déjà inscrit ? <a href="{{ route('visiteur.login') }}">Se connecter</a></p>
      </div>
    </div>
  </div>
</body>
</html>
