<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$databasePath = __DIR__ . '/../config/db.sqlite';
$db = new PDO('sqlite:' . $databasePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
$db->exec('PRAGMA foreign_keys = ON');

$getOrCreateIdentity = static function (PDO $db, string $email, string $nom, string $prenom, string $tel): int {
    $stmt = $db->prepare("SELECT id_identite FROM identites WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $id = $stmt->fetchColumn();
    if ($id !== false) {
        return (int)$id;
    }

    $stmt = $db->prepare("INSERT INTO identites (nom, prenom, email, tel)
                          VALUES (:nom, :prenom, :email, :tel)");
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':tel' => $tel
    ]);
    return (int)$db->lastInsertId();
};

$db->beginTransaction();
try {
    $cabinetName = 'Cabinet de démonstration';
    $stmt = $db->prepare('INSERT OR IGNORE INTO cabinets (nom) VALUES (:nom)');
    $stmt->execute([':nom' => $cabinetName]);
    $stmt = $db->prepare('SELECT id_cabinet FROM cabinets WHERE nom = :nom');
    $stmt->execute([':nom' => $cabinetName]);
    $cabinetId = (int)$stmt->fetchColumn();

    $vetIdentityId = $getOrCreateIdentity(
        $db,
        'veterinaire@demo.invalid',
        'Vétérinaire',
        'Démo',
        '0000000000'
    );
    $stmt = $db->prepare("SELECT id_medecin FROM medecins WHERE id_identite = :id");
    $stmt->execute([':id' => $vetIdentityId]);
    $vetId = $stmt->fetchColumn();
    if ($vetId === false) {
        $stmt = $db->prepare("INSERT INTO medecins (id_identite, id_cabinet) VALUES (:id, :cabinet)");
        $stmt->execute([':id' => $vetIdentityId, ':cabinet' => $cabinetId]);
        $vetId = $db->lastInsertId();
    } else {
        $stmt = $db->prepare('UPDATE medecins SET id_cabinet = :cabinet WHERE id_medecin = :id');
        $stmt->execute([':cabinet' => $cabinetId, ':id' => $vetId]);
    }

    $clientIdentityId = $getOrCreateIdentity(
        $db,
        'client@demo.invalid',
        'Client',
        'Démo',
        '0000000000'
    );
    $stmt = $db->prepare("SELECT id_client FROM clients WHERE id_identite = :id");
    $stmt->execute([':id' => $clientIdentityId]);
    $clientId = $stmt->fetchColumn();
    if ($clientId === false) {
        $stmt = $db->prepare("INSERT INTO clients (id_identite) VALUES (:id)");
        $stmt->execute([':id' => $clientIdentityId]);
        $clientId = $db->lastInsertId();
    }

    $stmtRole = $db->prepare("SELECT id_role FROM roles WHERE libelle = 'Client' LIMIT 1");
    $stmtRole->execute();
    $clientRoleId = $stmtRole->fetchColumn();
    if ($clientRoleId === false) {
        throw new RuntimeException("Le rôle Client est absent. Installez le schéma ou lancez la migration.");
    }

    $stmtUser = $db->prepare('SELECT id_utilisateur FROM utilisateurs WHERE id_identite = :id_identite');
    $stmtUser->execute([':id_identite' => $clientIdentityId]);
    $clientUserId = $stmtUser->fetchColumn();
    $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
    if ($clientUserId === false) {
        $stmtUser = $db->prepare('INSERT INTO utilisateurs (id_identite, mdp_hash)
                                  VALUES (:id_identite, :mdp_hash)');
        $stmtUser->execute([
            ':id_identite' => $clientIdentityId,
            ':mdp_hash' => $passwordHash
        ]);
        $clientUserId = (int)$db->lastInsertId();
    } else {
        $clientUserId = (int)$clientUserId;
        $stmtUser = $db->prepare('UPDATE utilisateurs SET mdp_hash = :mdp_hash, deleted_at = NULL
                                  WHERE id_utilisateur = :id_utilisateur');
        $stmtUser->execute([
            ':mdp_hash' => $passwordHash,
            ':id_utilisateur' => $clientUserId
        ]);
    }
    $stmt = $db->prepare('DELETE FROM utilisateur_role WHERE id_utilisateur = :id_utilisateur');
    $stmt->execute([':id_utilisateur' => $clientUserId]);
    $stmt = $db->prepare('INSERT INTO utilisateur_role (id_utilisateur, id_role)
                          VALUES (:id_utilisateur, :id_role)');
    $stmt->execute([
        ':id_utilisateur' => $clientUserId,
        ':id_role' => (int)$clientRoleId
    ]);

    $stmt = $db->prepare("SELECT id_species FROM espece WHERE titre = 'Chien'");
    $stmt->execute();
    $speciesId = $stmt->fetchColumn();
    if ($speciesId === false) {
        $stmt = $db->prepare("INSERT INTO espece (titre) VALUES ('Chien')");
        $stmt->execute();
        $speciesId = $db->lastInsertId();
    }

    $stmt = $db->prepare("SELECT id_animal FROM animal
                          WHERE id_client = :client AND nom_animal = 'Rex Démo'");
    $stmt->execute([':client' => (int)$clientId]);
    $animalId = $stmt->fetchColumn();
    if ($animalId === false) {
        $stmt = $db->prepare("INSERT INTO animal (id_client, id_utilisateur, nom_animal, id_species)
                              VALUES (:client, :utilisateur, 'Rex Démo', :species)");
        $stmt->execute([
            ':client' => (int)$clientId,
            ':utilisateur' => $clientUserId,
            ':species' => (int)$speciesId
        ]);
        $animalId = (int)$db->lastInsertId();
    } else {
        $stmt = $db->prepare('UPDATE animal SET id_utilisateur = :utilisateur
                              WHERE id_animal = :animal AND id_utilisateur IS NULL');
        $stmt->execute([':utilisateur' => $clientUserId, ':animal' => $animalId]);
    }

    $stmt = $db->prepare("SELECT id_statut FROM statut_rendez_vous WHERE libelle = 'Planifié'");
    $stmt->execute();
    $statusId = $stmt->fetchColumn();
    if ($statusId === false) {
        throw new RuntimeException("Le statut Planifié est absent du schéma.");
    }

    $stmt = $db->prepare('SELECT id_rendez_vous FROM rendez_vous
                          WHERE id_animal = :animal AND id_medecin = :medecin');
    $stmt->execute([':animal' => $animalId, ':medecin' => $vetId]);
    if ($stmt->fetchColumn() === false) {
        $stmt = $db->prepare('INSERT INTO rendez_vous
            (id_animal, id_medecin, id_cabinet, cabinet, datetime_prevue, id_statut, inCorbeille)
            VALUES (:animal, :medecin, :cabinet_id, :cabinet, :date, :status, 0)');
        $stmt->execute([
            ':animal' => $animalId,
            ':medecin' => $vetId,
            ':cabinet_id' => $cabinetId,
            ':cabinet' => $cabinetName,
            ':date' => (new DateTimeImmutable('today'))->modify('+5 days')->setTime(10, 0)->format('Y-m-d H:i:s'),
            ':status' => (int)$statusId
        ]);
        $appointmentId = (int)$db->lastInsertId();
        $stmt = $db->prepare("INSERT INTO journal_audit (id_rendez_vous, action) VALUES (:id, 'creer')");
        $stmt->execute([':id' => $appointmentId]);
    }

    $db->commit();
    fwrite(STDOUT, "Démo prête. Client : client@demo.invalid / password123. Consultation de Rex au {$cabinetName}.\n");
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Impossible de préparer les données de démonstration : {$e->getMessage()}\n");
    exit(1);
}
