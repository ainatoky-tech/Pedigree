<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestionnaire - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px; }
        .nav-links a { margin-right: 15px; color: #2563eb; text-decoration: none; font-weight: bold; }
        .filter-bar { background: #f1f5f9; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .filter-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
        .filter-form input, .filter-form select, .filter-form button { padding: 8px; border-radius: 4px; border: 1px solid #cbd5e1; }
        .filter-form button { background: #0f172a; color: white; border: none; cursor: pointer; font-weight: bold; }
        .filter-form label { display: block; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #475569; }
        .badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
<?php
/** @var object[] $consultations */
/** @var \App\models\Medecin[] $medecins */
/** @var \App\models\StatutRendezVous[] $statuts */
/** @var object $filtres */
/** @var string|null $error */
/** @var string|null $success */
?>
<div class="container">
    <div class="header">
        <h2>📋 Espace Gestionnaire</h2>
        <div class="nav-links">
            <a href="/gestion/dashboard">Consultations actives</a>
            <a href="/gestion/reportes">Consultations reportées</a>
            <a href="/gestion/corbeille">Corbeille</a>
            <a href="/logout" style="color: #dc2626;">Déconnexion</a>
        </div>
    </div>
    <?php if (!empty($error)): ?>
        <p style="padding:10px;background:#fee2e2;color:#991b1b;border-radius:4px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p style="padding:10px;background:#dcfce7;color:#166534;border-radius:4px;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <div class="filter-bar">
        <form class="filter-form" method="GET" action="/gestion/dashboard">
            <div>
                <label>Praticien</label>
                <select name="id_medecin">
                    <option value="">Tous les praticiens</option>
                    <?php foreach ($medecins as $medecin): ?>
                        <option value="<?= (int)$medecin->getIdMedecin() ?>" <?= (int)($filtres->id_medecin ?? 0) === $medecin->getIdMedecin() ? 'selected' : '' ?>>
                            Dr. <?= htmlspecialchars($medecin->getPrenom()) ?> <?= htmlspecialchars($medecin->getNom()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Statut</label>
                <select name="id_statut">
                    <option value="">Tous les statuts</option>
                    <?php foreach ($statuts as $statut): ?>
                        <option value="<?= (int)$statut->getIdStatut() ?>" <?= (int)($filtres->id_statut ?? 0) === $statut->getIdStatut() ? 'selected' : '' ?>>
                            <?= htmlspecialchars($statut->getLibelle()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Cabinet</label>
                <input type="text" name="cabinet" value="<?= htmlspecialchars($filtres->cabinet ?? '') ?>" placeholder="Salle A">
            </div>
            <div>
                <label>Date Début</label>
                <input type="date" name="date_debut" value="<?= htmlspecialchars($filtres->date_debut ?? '') ?>">
            </div>
            <div>
                <label>Date Fin</label>
                <input type="date" name="date_fin" value="<?= htmlspecialchars($filtres->date_fin ?? '') ?>">
            </div>
            <div>
                <label>Recherche médecin</label>
                <input type="text" name="search_medecin" value="<?= htmlspecialchars($filtres->search_medecin ?? '') ?>" placeholder="Nom médecin...">
            </div>
            <div>
                <label>Recherche client</label>
                <input type="text" name="search_client" value="<?= htmlspecialchars($filtres->search_client ?? '') ?>" placeholder="Nom client...">
            </div>
            <button type="submit">Filtrer</button>
        </form>
    </div>

    <form action="/gestion/bulk-trash" method="POST" style="margin-bottom: 15px;">
        <button type="submit" style="background: #eab308; color: white; border: none; padding: 10px 15px; border-radius: 4px; font-weight: bold; cursor: pointer;">
            📦 Mettre les RDV terminés et repoussés en corbeille
        </button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Animal</th>
                <th>Client</th>
                <th>Médecin</th>
                <th>Cabinet</th>
                <th>Date & Heure</th>
                <th>Statut</th>
                <th>Détails</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($consultations)): ?>
                <tr><td colspan="7" style="text-align:center;color:#94a3b8;">Aucune consultation trouvée.</td></tr>
            <?php else: ?>
                <?php foreach ($consultations as $c): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c->nom_animal) ?></strong></td>
                        <td><?= htmlspecialchars($c->prenom_client) ?> <?= htmlspecialchars($c->nom_client) ?></td>
                        <td>Dr. <?= htmlspecialchars($c->prenom_medecin) ?> <?= htmlspecialchars($c->nom_medecin) ?></td>
                        <td><?= htmlspecialchars($c->cabinet) ?></td>
                        <td><?= htmlspecialchars($c->datetime_prevue) ?></td>
                        <td><span class="badge"><?= htmlspecialchars($c->statut_libelle) ?></span></td>
                        <td><a href="/gestion/appointment/details/<?= $c->id_rendez_vous ?>" style="color:#2563eb;font-weight:bold;text-decoration:none;">Ouvrir</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
