<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$databasePath = __DIR__ . '/../config/db.sqlite';
if (!is_file($databasePath)) {
    fwrite(STDERR, "Base SQLite introuvable : {$databasePath}\n");
    exit(1);
}

$db = new PDO('sqlite:' . $databasePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
$db->exec('PRAGMA foreign_keys = ON');

$hasColumn = static function (PDO $db, string $table, string $column): bool {
    foreach ($db->query("PRAGMA table_info({$table})") as $row) {
        if ($row['name'] === $column) {
            return true;
        }
    }
    return false;
};

$db->beginTransaction();
try {
    $db->exec("CREATE TABLE IF NOT EXISTS cabinets (
        id_cabinet INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL UNIQUE,
        adresse TEXT,
        tel TEXT
    )");

    $defaultCabinet = 'Cabinet principal';
    $stmt = $db->prepare('INSERT OR IGNORE INTO cabinets (nom) VALUES (:nom)');
    $stmt->execute([':nom' => $defaultCabinet]);
    $stmt = $db->prepare('SELECT id_cabinet FROM cabinets WHERE nom = :nom');
    $stmt->execute([':nom' => $defaultCabinet]);
    $defaultCabinetId = (int)$stmt->fetchColumn();

    if (!$hasColumn($db, 'medecins', 'id_cabinet')) {
        $db->exec('ALTER TABLE medecins ADD COLUMN id_cabinet INTEGER REFERENCES cabinets(id_cabinet)');
    }
    if (!$hasColumn($db, 'rendez_vous', 'id_cabinet')) {
        $db->exec('ALTER TABLE rendez_vous ADD COLUMN id_cabinet INTEGER REFERENCES cabinets(id_cabinet)');
    }
    if (!$hasColumn($db, 'animal', 'id_utilisateur')) {
        $db->exec('ALTER TABLE animal ADD COLUMN id_utilisateur INTEGER REFERENCES utilisateurs(id_utilisateur) ON DELETE SET NULL');
    }

    $stmt = $db->prepare('UPDATE medecins SET id_cabinet = :cabinet WHERE id_cabinet IS NULL');
    $stmt->execute([':cabinet' => $defaultCabinetId]);

    $stmt = $db->prepare("INSERT INTO medecins (id_identite, id_cabinet)
                          SELECT u.id_identite, :cabinet
                          FROM utilisateurs u
                          JOIN utilisateur_role ur ON ur.id_utilisateur = u.id_utilisateur
                          JOIN roles r ON r.id_role = ur.id_role
                          WHERE r.libelle = 'Utilisateur'
                            AND u.deleted_at IS NULL
                            AND NOT EXISTS (
                                SELECT 1 FROM medecins m WHERE m.id_identite = u.id_identite
                            )");
    $stmt->execute([':cabinet' => $defaultCabinetId]);

    $db->exec("UPDATE rendez_vous
               SET id_cabinet = (
                   SELECT m.id_cabinet
                   FROM medecins m
                   WHERE m.id_medecin = rendez_vous.id_medecin
               )
               WHERE id_cabinet IS NULL");
    $db->exec("UPDATE animal
               SET id_utilisateur = (
                   SELECT u.id_utilisateur
                   FROM clients cl
                   JOIN utilisateurs u ON u.id_identite = cl.id_identite
                   WHERE cl.id_client = animal.id_client
                   LIMIT 1
               )
               WHERE id_utilisateur IS NULL");
    $db->exec("INSERT OR IGNORE INTO roles (libelle) VALUES ('Client')");

    $db->commit();
    fwrite(STDOUT, "Migration terminée dans {$databasePath} : cabinets associés aux médecins et rendez-vous, rôle Client disponible.\n");
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Échec de la migration : {$e->getMessage()}\n");
    exit(1);
}
