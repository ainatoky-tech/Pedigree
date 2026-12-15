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
    $stmt = $db->prepare('SELECT id_identite FROM identites WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $id = $stmt->fetchColumn();
    if ($id !== false) {
        return (int)$id;
    }

    $stmt = $db->prepare('INSERT INTO identites (nom, prenom, email, tel)
                          VALUES (:nom, :prenom, :email, :tel)');
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':tel' => $tel
    ]);
    return (int)$db->lastInsertId();
};

$getOrCreateRelatedId = static function (PDO $db, string $table, string $idColumn, int $identityId): int {
    $stmt = $db->prepare("SELECT {$idColumn} FROM {$table} WHERE id_identite = :id_identite");
    $stmt->execute([':id_identite' => $identityId]);
    $id = $stmt->fetchColumn();
    if ($id !== false) {
        return (int)$id;
    }

    $stmt = $db->prepare("INSERT INTO {$table} (id_identite) VALUES (:id_identite)");
    $stmt->execute([':id_identite' => $identityId]);
    return (int)$db->lastInsertId();
};

$getOrCreateCabinet = static function (PDO $db, string $name): int {
    $stmt = $db->prepare('INSERT OR IGNORE INTO cabinets (nom) VALUES (:nom)');
    $stmt->execute([':nom' => $name]);
    $stmt = $db->prepare('SELECT id_cabinet FROM cabinets WHERE nom = :nom');
    $stmt->execute([':nom' => $name]);
    return (int)$stmt->fetchColumn();
};

$clients = [
    [
        'nom' => 'Martin',
        'prenom' => 'Camille',
        'email' => 'camille.martin@test.invalid',
        'tel' => '0000000101',
        'animals' => [
            ['name' => 'Pixel', 'species' => 'Chien'],
            ['name' => 'Moka', 'species' => 'Chat']
        ]
    ],
    [
        'nom' => 'Bernard',
        'prenom' => 'Noa',
        'email' => 'noa.bernard@test.invalid',
        'tel' => '0000000102',
        'animals' => [
            ['name' => 'Biscotte', 'species' => 'Lapin'],
            ['name' => 'Plume', 'species' => 'Oiseau']
        ]
    ],
    [
        'nom' => 'Petit',
        'prenom' => 'Sacha',
        'email' => 'sacha.petit@test.invalid',
        'tel' => '0000000103',
        'animals' => [
            ['name' => 'Nova', 'species' => 'Chien'],
            ['name' => 'Chaussette', 'species' => 'Chat']
        ]
    ],
    [
        'nom' => 'Robert',
        'prenom' => 'Lina',
        'email' => 'lina.robert@test.invalid',
        'tel' => '0000000104',
        'animals' => [
            ['name' => 'Caramel', 'species' => 'Lapin'],
            ['name' => 'Oscar', 'species' => 'Chien']
        ]
    ]
];

$veterinarians = [
    ['nom' => 'Moreau', 'prenom' => 'Émile', 'email' => 'emile.moreau@test.invalid', 'tel' => '0000000201'],
    ['nom' => 'Garcia', 'prenom' => 'Léa', 'email' => 'lea.garcia@test.invalid', 'tel' => '0000000202']
];

$testUsers = [];
$testUserGroups = [
    ['role' => 'Administrateur', 'prefix' => 'admin', 'count' => 2],
    ['role' => 'Gestionnaire', 'prefix' => 'gestionnaire', 'count' => 6],
    ['role' => 'Utilisateur', 'prefix' => 'utilisateur', 'count' => 12]
];
foreach ($testUserGroups as $group) {
    for ($number = 1; $number <= $group['count']; $number++) {
        $testUsers[] = [
            'nom' => 'Test',
            'prenom' => sprintf('%s %02d', ucfirst($group['prefix']), $number),
            'email' => sprintf('%s.test%02d@test.invalid', $group['prefix'], $number),
            'tel' => sprintf('00000003%02d', count($testUsers) + 1),
            'role' => $group['role']
        ];
    }
}
foreach ($clients as $client) {
    $testUsers[] = [
        'nom' => $client['nom'],
        'prenom' => $client['prenom'],
        'email' => $client['email'],
        'tel' => $client['tel'],
        'role' => 'Client'
    ];
}

$appointments = [
    ['animal' => 0, 'vet' => 0, 'days' => -12, 'hour' => 9, 'minute' => 0, 'status' => 'Terminé'],
    ['animal' => 1, 'vet' => 1, 'days' => -8, 'hour' => 10, 'minute' => 30, 'status' => 'Terminé'],
    ['animal' => 2, 'vet' => 0, 'days' => -3, 'hour' => 11, 'minute' => 0, 'status' => 'Annulé'],
    ['animal' => 3, 'vet' => 1, 'days' => -1, 'hour' => 14, 'minute' => 0, 'status' => 'Terminé'],
    ['animal' => 4, 'vet' => 0, 'days' => 1, 'hour' => 9, 'minute' => 30, 'status' => 'Planifié'],
    ['animal' => 5, 'vet' => 1, 'days' => 3, 'hour' => 10, 'minute' => 0, 'status' => 'Planifié'],
    ['animal' => 6, 'vet' => 0, 'days' => 7, 'hour' => 13, 'minute' => 30, 'status' => 'Planifié'],
    ['animal' => 7, 'vet' => 1, 'days' => 14, 'hour' => 15, 'minute' => 0, 'status' => 'Planifié'],
    ['animal' => 0, 'vet' => 1, 'days' => 21, 'hour' => 9, 'minute' => 0, 'status' => 'Planifié'],
    ['animal' => 3, 'vet' => 0, 'days' => 30, 'hour' => 11, 'minute' => 30, 'status' => 'Planifié']
];

$db->beginTransaction();
try {
    $statusIds = [];
    foreach ($db->query('SELECT id_statut, libelle FROM statut_rendez_vous') as $row) {
        $statusIds[$row['libelle']] = (int)$row['id_statut'];
    }
    foreach (['Planifié', 'Terminé', 'Annulé'] as $requiredStatus) {
        if (!isset($statusIds[$requiredStatus])) {
            throw new RuntimeException("Le statut requis « {$requiredStatus} » est absent. Installez d'abord le schéma.");
        }
    }

    $roleIds = [];
    foreach ($db->query('SELECT id_role, libelle FROM roles') as $row) {
        $roleIds[$row['libelle']] = (int)$row['id_role'];
    }
    foreach (['Administrateur', 'Gestionnaire', 'Utilisateur', 'Client'] as $requiredRole) {
        if (!isset($roleIds[$requiredRole])) {
            throw new RuntimeException("Le rôle requis « {$requiredRole} » est absent. Installez d'abord le schéma.");
        }
    }

    $cabinetNames = ['Clinique fictive Nord', 'Clinique fictive Sud'];
    $cabinetIds = array_map(
        static fn (string $name): int => $getOrCreateCabinet($db, $name),
        $cabinetNames
    );

    $findUser = $db->prepare('SELECT id_utilisateur FROM utilisateurs WHERE id_identite = :id_identite');
    $insertUser = $db->prepare('INSERT INTO utilisateurs (id_identite, mdp_hash) VALUES (:id_identite, :mdp_hash)');
    $updateUser = $db->prepare('UPDATE utilisateurs SET mdp_hash = :mdp_hash, deleted_at = NULL
                                WHERE id_utilisateur = :id_utilisateur');
    $deleteUserRoles = $db->prepare('DELETE FROM utilisateur_role WHERE id_utilisateur = :id_utilisateur');
    $insertUserRole = $db->prepare('INSERT INTO utilisateur_role (id_utilisateur, id_role)
                                    VALUES (:id_utilisateur, :id_role)');
    $userEmailsByRole = [];
    foreach ($testUsers as $testUser) {
        $identityId = $getOrCreateIdentity(
            $db,
            $testUser['email'],
            $testUser['nom'],
            $testUser['prenom'],
            $testUser['tel']
        );
        $findUser->execute([':id_identite' => $identityId]);
        $userId = $findUser->fetchColumn();
        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);

        if ($userId === false) {
            $insertUser->execute([
                ':id_identite' => $identityId,
                ':mdp_hash' => $passwordHash
            ]);
            $userId = (int)$db->lastInsertId();
        } else {
            $userId = (int)$userId;
            $updateUser->execute([
                ':mdp_hash' => $passwordHash,
                ':id_utilisateur' => $userId
            ]);
        }

        $deleteUserRoles->execute([':id_utilisateur' => $userId]);
        $insertUserRole->execute([
            ':id_utilisateur' => $userId,
            ':id_role' => $roleIds[$testUser['role']]
        ]);
        $userEmailsByRole[$testUser['role']][] = $testUser['email'];
    }

    $veterinarianIds = [];
    $veterinarianCabinetIds = [];
    $assignCabinet = $db->prepare('UPDATE medecins SET id_cabinet = :cabinet WHERE id_medecin = :medecin');
    foreach ($veterinarians as $index => $veterinarian) {
        $identityId = $getOrCreateIdentity(
            $db,
            $veterinarian['email'],
            $veterinarian['nom'],
            $veterinarian['prenom'],
            $veterinarian['tel']
        );
        $veterinarianIds[] = $getOrCreateRelatedId($db, 'medecins', 'id_medecin', $identityId);
        $veterinarianCabinetIds[] = $cabinetIds[$index % count($cabinetIds)];
        $assignCabinet->execute([
            ':cabinet' => $veterinarianCabinetIds[$index],
            ':medecin' => $veterinarianIds[$index]
        ]);
    }

    $animalIds = [];
    foreach ($clients as $client) {
        $identityId = $getOrCreateIdentity(
            $db,
            $client['email'],
            $client['nom'],
            $client['prenom'],
            $client['tel']
        );
        $clientId = $getOrCreateRelatedId($db, 'clients', 'id_client', $identityId);

        foreach ($client['animals'] as $animal) {
            $stmt = $db->prepare('SELECT id_species FROM espece WHERE titre = :titre');
            $stmt->execute([':titre' => $animal['species']]);
            $speciesId = $stmt->fetchColumn();
            if ($speciesId === false) {
                $stmt = $db->prepare('INSERT INTO espece (titre) VALUES (:titre)');
                $stmt->execute([':titre' => $animal['species']]);
                $speciesId = $db->lastInsertId();
            }

            $stmt = $db->prepare('SELECT id_animal FROM animal
                                  WHERE id_client = :client AND nom_animal = :nom');
            $stmt->execute([':client' => $clientId, ':nom' => $animal['name']]);
            $animalId = $stmt->fetchColumn();
            if ($animalId === false) {
                $stmt = $db->prepare('INSERT INTO animal (id_client, nom_animal, id_species)
                                      VALUES (:client, :nom, :species)');
                $stmt->execute([
                    ':client' => $clientId,
                    ':nom' => $animal['name'],
                    ':species' => (int)$speciesId
                ]);
                $animalId = $db->lastInsertId();
            }
            $animalIds[] = (int)$animalId;
        }
    }

    $findAppointment = $db->prepare('SELECT id_rendez_vous FROM rendez_vous
                                     WHERE id_animal = :animal AND id_medecin = :medecin LIMIT 1');
    $insertAppointment = $db->prepare('INSERT INTO rendez_vous
        (id_animal, id_medecin, id_cabinet, cabinet, datetime_prevue, id_statut, inCorbeille)
        VALUES (:animal, :medecin, :id_cabinet, :cabinet, :date, :statut, 0)');
    $insertAudit = $db->prepare("INSERT INTO journal_audit (id_rendez_vous, action)
                                 VALUES (:id, 'creer')");
    $createdAppointments = 0;

    foreach ($appointments as $appointment) {
        $animalId = $animalIds[$appointment['animal']];
        $vetId = $veterinarianIds[$appointment['vet']];
        $cabinetId = $veterinarianCabinetIds[$appointment['vet']];
        $cabinet = $cabinetNames[$appointment['vet'] % count($cabinetNames)];
        $findAppointment->execute([':animal' => $animalId, ':medecin' => $vetId]);
        if ($findAppointment->fetchColumn() !== false) {
            continue;
        }

        $date = (new DateTimeImmutable('today'))
            ->modify(sprintf('%+d days', $appointment['days']))
            ->setTime($appointment['hour'], $appointment['minute'])
            ->format('Y-m-d H:i:s');
        $insertAppointment->execute([
            ':animal' => $animalId,
            ':medecin' => $vetId,
            ':id_cabinet' => $cabinetId,
            ':cabinet' => $cabinet,
            ':date' => $date,
            ':statut' => $statusIds[$appointment['status']]
        ]);
        $insertAudit->execute([':id' => (int)$db->lastInsertId()]);
        $createdAppointments++;
    }

    $db->commit();
    fwrite(STDOUT, "Données fictives prêtes dans {$databasePath} : 24 comptes créés ou mis à jour (2 administrateurs, 6 gestionnaires, 12 utilisateurs, 4 clients), 4 clients, 2 vétérinaires, 8 animaux et {$createdAppointments} nouveaux rendez-vous.\n");
    fwrite(STDOUT, "Mot de passe commun des comptes fictifs : password123 (usage local uniquement).\n");
    foreach ($userEmailsByRole as $role => $emails) {
        fwrite(STDOUT, "{$role} : " . implode(', ', $emails) . "\n");
    }
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Impossible de générer les données fictives : {$e->getMessage()}\n");
    exit(1);
}
