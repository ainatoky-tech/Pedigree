<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Corbeille des consultations</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px; }
        .nav-links a { margin-right: 15px; color: #2563eb; text-decoration: none; font-weight: bold; }
        .filter-bar { background: #f1f5f9; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .filter-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
        .filter-form input, .filter-form select, .filter-form button { padding: 8px; border-radius: 4px; border: 1px solid #cbd5e1; }
        .filter-form label { display: block; font-size: 12px; }
        .filter-form button { background: #0f172a; color: white; border: none; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #475569; }
        .actions { display: flex; gap: 6px; }
        .actions button { padding: 6px 9px; border: 0; border-radius: 4px; color: white; cursor: pointer; }
        .restore { background: #2563eb; }
        .delete { background: #dc2626; }
    </style>
</head>
<body>
<?php
/** @var object[] $consultations */
/** @var object[] $medecins */
/** @var object[] $statuts */
/** @var object $filtres */
/** @var string|null $error */
/** @var string|null $success */
?>
<div class="container">
    <div class="header">
        <h2>Corbeille des consultations</h2>
        <div class="nav-links">
            <a href="/gestion/dashboard">Consultations actives</a>
            <a href="/gestion/reportes">Consultations reportées</a>
            <a href="/gestion/corbeille">Corbeille</a>
            <a href="/logout" style="color:#dc2626;">Déconnexion</a>
        </div>
    </div>
    <?php if (!empty($error)): ?>
        <p style="padding:10px;background:#fee2e2;color:#991b1b;border-radius:4px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p style="padding:10px;background:#dcfce7;color:#166534;border-radius:4px;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <div class="filter-bar">
        <form class="filter-form" method="GET" action="/gestion/corbeille">
            <div>
                <label for="medecin">Praticien</label>
                <select id="medecin" name="id_medecin">
                    <option value="">Tous les praticiens</option>
                    <?php foreach ($medecins as $medecin): ?>
                        <option value="<?= (int)$medecin->getIdMedecin() ?>" <?= (int)($filtres->id_medecin ?? 0) === $medecin->getIdMedecin() ? 'selected' : '' ?>>
                            Dr. <?= htmlspecialchars($medecin->getPrenom()) ?> <?= htmlspecialchars($medecin->getNom()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="statut">Statut</label>
                <select id="statut" name="id_statut">
                    <option value="">Tous les statuts</option>
                    <?php foreach ($statuts as $statut): ?>
                        <option value="<?= (int)$statut->getIdStatut() ?>" <?= (int)($filtres->id_statut ?? 0) === $statut->getIdStatut() ? 'selected' : '' ?>>
                            <?= htmlspecialchars($statut->getLibelle()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="cabinet">Cabinet</label>
                <input id="cabinet" type="text" name="cabinet" value="<?= htmlspecialchars($filtres->cabinet ?? '') ?>">
            </div>
            <div>
                <label for="date-debut">Date début</label>
                <input id="date-debut" type="date" name="date_debut" value="<?= htmlspecialchars($filtres->date_debut ?? '') ?>">
            </div>
            <div>
                <label for="date-fin">Date fin</label>
                <input id="date-fin" type="date" name="date_fin" value="<?= htmlspecialchars($filtres->date_fin ?? '') ?>">
            </div>
            <div>
                <label for="search-medecin">Nom du médecin</label>
                <input id="search-medecin" type="text" name="search_medecin" value="<?= htmlspecialchars($filtres->search_medecin ?? '') ?>">
            </div>
            <div>
                <label for="search-client">Nom du client</label>
                <input id="search-client" type="text" name="search_client" value="<?= htmlspecialchars($filtres->search_client ?? '') ?>">
            </div>
            <button type="submit">Filtrer</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Animal</th>
                <th>Client</th>
                <th>Médecin</th>
                <th>Cabinet</th>
                <th>Date & heure</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($consultations)): ?>
                <tr><td colspan="7" style="text-align:center;color:#94a3b8;">La corbeille est vide.</td></tr>
            <?php else: ?>
                <?php foreach ($consultations as $consultation): ?>
                    <tr>
                        <td><?= htmlspecialchars($consultation->nom_animal) ?></td>
                        <td><?= htmlspecialchars($consultation->prenom_client) ?> <?= htmlspecialchars($consultation->nom_client) ?></td>
                        <td>Dr. <?= htmlspecialchars($consultation->prenom_medecin) ?> <?= htmlspecialchars($consultation->nom_medecin) ?></td>
                        <td><?= htmlspecialchars($consultation->cabinet) ?></td>
                        <td><?= htmlspecialchars($consultation->datetime_prevue) ?></td>
                        <td><?= htmlspecialchars($consultation->statut_libelle) ?></td>
                        <td>
                            <div class="actions">
                                <a href="/gestion/appointment/details/<?= (int)$consultation->id_rendez_vous ?>">Détails</a>
                                <form action="/gestion/appointment/restore/<?= (int)$consultation->id_rendez_vous ?>" method="POST">
                                    <button class="restore" type="submit">Restaurer</button>
                                </form>
                                <form action="/gestion/appointment/delete-permanently/<?= (int)$consultation->id_rendez_vous ?>" method="POST"
                                      onsubmit="return confirm('Supprimer définitivement ce rendez-vous ?');">
                                    <button class="delete" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
