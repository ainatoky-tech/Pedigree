<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>403 - Accès Refusé</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; color: #1e293b; text-align: center; padding: 50px; }
        .container { max-width: 500px; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin: 0 auto; border-top: 4px solid #ef4444; }
        h1 { color: #ef4444; margin-top: 0; }
        a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h1>403 - Accès Non Autorisé</h1>
    <p><?= htmlspecialchars($message ?? "Vous n'avez pas les droits requis.") ?></p>
    <a href="/login">Retour à l'écran de connexion</a>
</div>
</body>
</html>
