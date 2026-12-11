<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedigree - Connexion Sécurisée</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); width: 100%; max-width: 400px; box-sizing: border-box; }
        h2 { margin-top: 0; color: #1e293b; font-size: 24px; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #475569; font-size: 14px; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        button { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; font-size: 16px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 10px; transition: background 0.2s; }
        button:hover { background: #1d4ed8; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: bold; border-left: 4px solid; }
        .alert-error { background: #fee2e2; color: #991b1b; border-color: #ef4444; }
        .alert-success { background: #dcfce7; color: #166534; border-color: #22c55e; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Connexion Système</h2>

    <!-- Affichage dynamique des alertes système -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty(Flight::request()->query->success)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars(Flight::request()->query->success) ?>
        </div>
    <?php endif; ?>

    <!-- Formulaire natif transmettant les données en POST -->
    <form action="/login" method="POST">
        <div class="form-group">
            <label for="email">Adresse e-mail professionnelle</label>
            <input type="email" id="email" name="email" placeholder="nom@clinique.com" required autocomplete="username">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>

</body>
</html>
