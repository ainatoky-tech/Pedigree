<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche du personnel</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; padding: 40px; }
        .card { max-width: 650px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin: 0 auto; }
        h2 { border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; color: #1e293b; }
        .detail { margin: 16px 0; color: #334155; }
        .detail strong { display: inline-block; min-width: 160px; }
        a { color: #2563eb; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
<?php /** @var object $staff */ ?>
<main class="card">
    <h2>Fiche détaillée du personnel</h2>
    <p class="detail"><strong>Nom :</strong> <?= htmlspecialchars($staff->nom) ?> <?= htmlspecialchars($staff->prenom) ?></p>
    <p class="detail"><strong>E-mail :</strong> <?= htmlspecialchars($staff->email) ?></p>
    <p class="detail"><strong>Téléphone :</strong> <?= htmlspecialchars($staff->tel) ?></p>
    <p class="detail"><strong>Rôle(s) :</strong> <?= htmlspecialchars($staff->role_libelles ?? '') ?></p>
    <p class="detail"><strong>Entrée en service :</strong> <?= htmlspecialchars($staff->created_at) ?></p>
    <p class="detail"><strong>État du compte :</strong> <?= empty($staff->deleted_at) ? 'Actif' : 'Dans la corbeille' ?></p>
    <?php if (!empty($staff->deleted_at)): ?>
        <p class="detail"><strong>Mis en corbeille le :</strong> <?= htmlspecialchars($staff->deleted_at) ?></p>
    <?php endif; ?>
    <p><a href="/admin/staff">← Retour à la liste du personnel</a></p>
</main>
</body>
</html>
