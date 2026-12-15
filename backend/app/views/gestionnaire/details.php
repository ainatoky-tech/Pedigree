<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails Consultation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; padding: 40px; }
        .card { max-width: 600px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin: 0 auto; }
        h2 { border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; color: #1e293b; }
        .meta-group { margin-bottom: 20px; }
        .meta-group h3 { color: #475569; font-size: 16px; margin-bottom: 5px; }
        .meta-group p { margin: 0; font-size: 15px; color: #0f172a; }
        .history-list { background: #f1f5f9; padding: 15px; border-radius: 6px; list-style-type: none; margin: 0; padding-left: 20px; }
        .history-list li { margin-bottom: 8px; font-size: 14px; }
        .bold-date { font-weight: bold; color: #2563eb; }
    </style>
</head>
<body>
<?php
/** @var \stdClass $rdv */
/** @var \App\models\ReportRendezVous[] $reports */
/** @var object[] $journal */
/** @var string|null $error */
/** @var string|null $success */
?>
<div class="card">
    <h2>Fiche Détaillée du Rendez-vous</h2>
    <?php if (!empty($error)): ?>
        <p style="padding:10px;background:#fee2e2;color:#991b1b;border-radius:4px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p style="padding:10px;background:#dcfce7;color:#166534;border-radius:4px;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>
    
    <div class="meta-group">
        <h3>Patient & Animal</h3>
        <p><strong>Animal :</strong> <?= htmlspecialchars($rdv->nom_animal) ?></p>
        <p><strong>Espèce :</strong> <?= htmlspecialchars($rdv->espece) ?></p>
        <p><strong>Propriétaire :</strong> <?= htmlspecialchars($rdv->prenom_client) ?> <?= htmlspecialchars($rdv->nom_client) ?></p>
        <p><strong>Contact :</strong> <?= htmlspecialchars($rdv->tel_client) ?> | <?= htmlspecialchars($rdv->email_client) ?></p>
    </div>

    <div class="meta-group">
        <h3>Praticien & Lieu</h3>
        <p>Dr. <?= htmlspecialchars($rdv->prenom_medecin) ?> <?= htmlspecialchars($rdv->nom_medecin) ?></p>
        <p><strong>Cabinet :</strong> <?= htmlspecialchars($rdv->cabinet) ?></p>
        <p><strong>Statut :</strong> <?= htmlspecialchars($rdv->statut_libelle) ?></p>
    </div>

    <div class="meta-group">
        <h3>Historique des Planifications & Reports</h3>
        <p>Date initiale prévue : <?= htmlspecialchars($rdv->datetime_initiale) ?></p>
        
        <?php if (!empty($reports)): ?>
            <h4 style="margin: 10px 0 5px 0; font-size: 14px;">Suivi des reports :</h4>
            <ul class="history-list">
                <?php $totalReports = count($reports); ?>
                <?php foreach ($reports as $index => $r): ?>
                    <li>
                        Modification du <?= htmlspecialchars($r->getDateModification()) ?> : 
                        Décalé de <?= htmlspecialchars($r->getDateConsultationOrigine()) ?> au 
                        <!-- Règle de gestion : Marquer en gras la date du dernier report de la liste -->
                        <span class="<?= ($index === $totalReports - 1) ? 'bold-date' : '' ?>">
                            <?= htmlspecialchars($r->getDateReport()) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <?php if ((int)$rdv->inCorbeille === 0 && !in_array($rdv->statut_libelle, ['Annulé', 'Terminé'], true)): ?>
        <div class="meta-group">
            <h3>Actions du gestionnaire</h3>
            <form action="/gestion/appointment/report/<?= (int)$rdv->id_rendez_vous ?>" method="POST">
                <label for="datetime-prevue">Reporter à :</label>
                <input id="datetime-prevue" type="datetime-local" name="datetime_prevue"
                       value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($rdv->datetime_prevue))) ?>" required>
                <button type="submit">Enregistrer le report</button>
            </form>
            <form action="/gestion/appointment/cancel/<?= (int)$rdv->id_rendez_vous ?>" method="POST" style="margin-top:10px;"
                  onsubmit="return confirm('Annuler ce rendez-vous ?');">
                <button type="submit">Annuler le rendez-vous</button>
            </form>
            <form action="/gestion/appointment/complete/<?= (int)$rdv->id_rendez_vous ?>" method="POST" style="margin-top:10px;">
                <button type="submit">Marquer comme terminé</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="meta-group">
        <h3>Journal des actions</h3>
        <?php if (empty($journal)): ?>
            <p>Aucune action enregistrée.</p>
        <?php else: ?>
            <ul class="history-list">
                <?php foreach ($journal as $action): ?>
                    <li><?= htmlspecialchars($action->date_action) ?> — <?= htmlspecialchars($action->action) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    
    <p style="margin-top:25px;"><a href="/gestion/dashboard" style="color:#2563eb; font-weight:bold; text-decoration:none;">➔ Retour au Dashboard</a></p>
</div>
</body>
</html>
