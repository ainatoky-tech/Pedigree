<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration du Personnel</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; }
        .btn-promote { background: #2563eb; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-trash { background: #ef4444; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; }
        .btn-secondary { background: #475569; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .filter-form { display: flex; gap: 10px; align-items: center; margin: 18px 0; }
        .filter-form select, .filter-form button { padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; }
        .notice { padding: 10px 12px; border-radius: 5px; margin: 12px 0; }
        .notice-error { background: #fee2e2; color: #991b1b; }
        .notice-success { background: #dcfce7; color: #166534; }
        .btn-create { display: inline-block; background: #16a34a; color: white; padding: 9px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-bottom: 12px; }
        h3 { color: #475569; border-left: 4px solid #cbd5e1; padding-left: 10px; }
    </style>
</head>
<body>
<?php
/** @var \stdClass[] $staffActif */
/** @var \stdClass[] $staffCorbeille */
/** @var string|null $roleActuel */
/** @var string|null $error */
/** @var string|null $success */
?>
<div class="container">
    <div class="header">
        <h2>⚙️ Console Administrateur - Personnel</h2>
        <a href="/logout" style="color: #dc2626; font-weight: bold; text-decoration: none;">Déconnexion</a>
    </div>

    <?php if (!empty($error)): ?>
        <p class="notice notice-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="notice notice-success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <a class="btn-create" href="/admin/staff/new">Créer un compte</a>

    <form class="filter-form" method="GET" action="/admin/staff">
        <label for="role-filter">Filtrer par rôle :</label>
        <select id="role-filter" name="role">
            <option value="">Tous les employés et gestionnaires</option>
            <option value="Utilisateur" <?= $roleActuel === 'Utilisateur' ? 'selected' : '' ?>>Employés</option>
            <option value="Gestionnaire" <?= $roleActuel === 'Gestionnaire' ? 'selected' : '' ?>>Gestionnaires</option>
        </select>
        <button type="submit">Filtrer</button>
    </form>

    <h3>Membres du personnel actifs</h3>
    <table>
        <thead>
            <tr>
                <th>Nom & Prénom</th>
                <th>E-mail</th>
                <th>Rôle Actuel</th>
                <th>Entrée en service</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($staffActif)): ?>
                <tr><td colspan="5" style="text-align:center; color:#94a3b8;">Aucun membre du personnel actif.</td></tr>
            <?php else: ?>
                <?php foreach ($staffActif as $s): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($s->nom) ?> <?= htmlspecialchars($s->prenom) ?></strong></td>
                    <td><?= htmlspecialchars($s->email) ?></td>
                    <td><?= htmlspecialchars($s->role_libelle) ?></td>
                    <td><?= htmlspecialchars($s->created_at) ?></td>
                    <td>
                        <div style="display:flex; gap:5px;">
                            <a class="btn-secondary" href="/admin/staff/details/<?= (int)$s->id_utilisateur ?>">Fiche</a>
                            <?php if ($s->role_libelle === 'Utilisateur'): ?>
                                <form action="/admin/staff/promote/<?= $s->id_utilisateur ?>" method="POST">
                                    <button type="submit" class="btn-promote">Promouvoir</button>
                                </form>
                            <?php endif; ?>
                            
                            <form action="/admin/staff/trash/<?= $s->id_utilisateur ?>" method="POST">
                                <button type="submit" class="btn-trash">Mettre en corbeille</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <h3 style="color:#ef4444;">🗑️ Comptes suspendus (Corbeille)</h3>
    <table>
        <thead>
            <tr>
                <th>Nom & Prénom</th>
                <th>Rôle</th>
                <th>Mis en corbeille le</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($staffCorbeille)): ?>
                <tr><td colspan="4" style="text-align:center; color:#94a3b8;">La corbeille est vide.</td></tr>
            <?php else: ?>
                <?php foreach ($staffCorbeille as $sc): ?>
                    <tr>
                        <td><?= htmlspecialchars($sc->nom) ?> <?= htmlspecialchars($sc->prenom) ?></td>
                        <td><?= htmlspecialchars($sc->role_libelle) ?></td>
                        <td><span style="color:#ef4444; font-weight:bold;"><?= htmlspecialchars($sc->deleted_at) ?></span></td>
                        <td>
                            <div style="display:flex; gap:5px;">
                                <a class="btn-secondary" href="/admin/staff/details/<?= (int)$sc->id_utilisateur ?>">Fiche</a>
                                <form action="/admin/staff/restore/<?= (int)$sc->id_utilisateur ?>" method="POST">
                                    <button type="submit" class="btn-promote">Restaurer</button>
                                </form>
                                <form action="/admin/staff/delete-permanently/<?= (int)$sc->id_utilisateur ?>" method="POST"
                                      onsubmit="return confirm('Supprimer définitivement ce compte ?');">
                                    <button type="submit" class="btn-trash">Supprimer définitivement</button>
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
