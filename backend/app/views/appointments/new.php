<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau rendez-vous</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; padding: 40px 20px; }
        .card { max-width: 650px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin: 0 auto; }
        h1 { color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
        label { display: block; margin: 16px 0 6px; font-weight: bold; color: #475569; }
        input, select, button { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 20px; border: 0; background: #2563eb; color: white; font-weight: bold; cursor: pointer; }
        .notice { padding: 10px; border-radius: 4px; margin: 12px 0; }
        .error { background: #fee2e2; color: #991b1b; }
        .success { background: #dcfce7; color: #166534; }
        .top-link { float: right; display: flex; gap: 12px; }
    </style>
</head>
<body>
<?php
/** @var object[] $animaux */
/** @var \App\models\Medecin[] $medecins */
/** @var object[] $cabinets */
/** @var string|null $error */
/** @var string|null $success */
?>
<main class="card">
    <nav class="top-link">
        <a href="/utilisateur/consultations">Mes consultations</a>
        <a href="/logout">Déconnexion</a>
    </nav>
    <h1>Saisir un rendez-vous</h1>
    <?php if (!empty($error)): ?>
        <p class="notice error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="notice success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php if (empty($animaux) || empty($medecins) || empty($cabinets)): ?>
        <p>La saisie est indisponible : ajoutez d’abord au moins un animal, un médecin et un cabinet dans la base.</p>
    <?php else: ?>
        <form action="/appointments/new" method="POST">
            <label for="animal">Patient / animal</label>
            <select id="animal" name="id_animal" required>
                <option value="">Choisir un animal</option>
                <?php foreach ($animaux as $animal): ?>
                    <option value="<?= (int)$animal->id_animal ?>">
                        <?= htmlspecialchars($animal->nom_animal) ?> — <?= htmlspecialchars($animal->prenom_maitre) ?> <?= htmlspecialchars($animal->nom_maitre) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="medecin">Médecin</label>
            <select id="medecin" name="id_medecin" required>
                <option value="">Choisir un médecin</option>
                <?php foreach ($medecins as $medecin): ?>
                    <option value="<?= (int)$medecin->getIdMedecin() ?>" data-cabinet-id="<?= $medecin->getIdCabinet() ?>">
                        Dr. <?= htmlspecialchars($medecin->getPrenom()) ?> <?= htmlspecialchars($medecin->getNom()) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="cabinet">Cabinet</label>
            <select id="cabinet" name="id_cabinet" required>
                <option value="">Choisir un cabinet</option>
                <?php foreach ($cabinets as $cabinet): ?>
                    <option value="<?= (int)$cabinet->id_cabinet ?>">
                        <?= htmlspecialchars($cabinet->nom, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="datetime">Date et heure</label>
            <input id="datetime" type="datetime-local" name="datetime_prevue" required>

            <button type="submit">Enregistrer le rendez-vous</button>
        </form>
    <?php endif; ?>
</main>
<script>
    const medecinSelect = document.getElementById('medecin');
    const cabinetSelect = document.getElementById('cabinet');
    if (medecinSelect && cabinetSelect) {
        medecinSelect.addEventListener('change', () => {
            const cabinetId = medecinSelect.selectedOptions[0].dataset.cabinetId;
            if (cabinetId) {
                cabinetSelect.value = cabinetId;
            }
        });
    }
</script>
</body>
</html>
