<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte personnel</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; padding: 40px 20px; }
        .card { max-width: 620px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin: 0 auto; }
        h1 { color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
        label { display: block; margin: 15px 0 6px; font-weight: bold; color: #475569; }
        input, select, button { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 20px; border: 0; background: #2563eb; color: white; font-weight: bold; cursor: pointer; }
        .notice { padding: 10px; border-radius: 4px; background: #fee2e2; color: #991b1b; }
        a { color: #2563eb; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
<?php /** @var string|null $error */ ?>
<main class="card">
    <h1>Créer un compte personnel</h1>
    <?php if (!empty($error)): ?>
        <p class="notice"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="/admin/staff/new" method="POST">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" maxlength="100" required>

        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" maxlength="100" required>

        <label for="email">E-mail professionnel</label>
        <input id="email" type="email" name="email" maxlength="150" required>

        <label for="tel">Téléphone</label>
        <input id="tel" name="tel" maxlength="20" required>

        <label for="role">Rôle</label>
        <select id="role" name="role" required>
            <option value="Utilisateur">Employé</option>
            <option value="Gestionnaire">Gestionnaire</option>
        </select>

        <label for="password">Mot de passe temporaire (10 caractères minimum)</label>
        <input id="password" type="password" name="password" minlength="10" autocomplete="new-password" required>

        <label for="password-confirmation">Confirmer le mot de passe</label>
        <input id="password-confirmation" type="password" name="password_confirmation" minlength="10" autocomplete="new-password" required>

        <button type="submit">Créer le compte</button>
    </form>
    <p><a href="/admin/staff">← Retour à la liste du personnel</a></p>
</main>
</body>
</html>
