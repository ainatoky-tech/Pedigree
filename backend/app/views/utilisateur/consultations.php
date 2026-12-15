<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes consultations</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; color: #1e293b; padding: 32px 16px; }
        main { max-width: 1100px; margin: auto; background: white; padding: 24px; border-radius: 8px; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; }
        a { color: #2563eb; }
        @media (max-width: 750px) {
            main { overflow-x: auto; }
            table { min-width: 750px; }
        }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Mes consultations</h1>
        <nav>
            <a href="/appointments/new">Nouveau rendez-vous</a>
            &nbsp;|&nbsp;
            <a href="/logout">Déconnexion</a>
        </nav>
    </header>

    <?php if (empty($consultations)): ?>
        <p>Aucune consultation ne vous est actuellement attribuée.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Date</th>
                <th>Animal</th>
                <th>Client</th>
                <th>Cabinet</th>
                <th>Statut</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($consultations as $consultation): ?>
                <tr>
                    <td><?= htmlspecialchars($consultation->datetime_prevue, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?= htmlspecialchars($consultation->nom_animal, ENT_QUOTES, 'UTF-8') ?>
                        (<?= htmlspecialchars($consultation->espece, ENT_QUOTES, 'UTF-8') ?>)
                    </td>
                    <td>
                        <?= htmlspecialchars($consultation->prenom_client, ENT_QUOTES, 'UTF-8') ?>
                        <?= htmlspecialchars($consultation->nom_client, ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td><?= htmlspecialchars($consultation->nom_cabinet ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($consultation->statut, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
