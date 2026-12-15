<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$databasePath = __DIR__ . '/../config/db.sqlite';
$password = getenv('PEDIGREE_ADMIN_PASSWORD');
if ($password === false || strlen($password) < 10) {
    fwrite(STDERR, "Définissez PEDIGREE_ADMIN_PASSWORD avec un mot de passe d'au moins 10 caractères.\n");
    exit(1);
}
putenv('PEDIGREE_ADMIN_PASSWORD');

$prompt = static function (string $label): string {
    fwrite(STDOUT, $label);
    return trim((string)fgets(STDIN));
};

$nom = $prompt('Nom : ');
$prenom = $prompt('Prénom : ');
$email = $prompt('E-mail : ');
$tel = $prompt('Téléphone : ');

if ($nom === '' || $prenom === '' || $tel === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Les informations du compte sont incomplètes ou l'e-mail est invalide.\n");
    exit(1);
}

$db = new PDO('sqlite:' . $databasePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
$db->exec('PRAGMA foreign_keys = ON');

$db->beginTransaction();
try {
    $stmtRole = $db->prepare("SELECT id_role FROM roles WHERE libelle = 'Administrateur' LIMIT 1");
    $stmtRole->execute();
    $idRole = $stmtRole->fetchColumn();
    if ($idRole === false) {
        throw new RuntimeException("Le schéma est absent ou le rôle Administrateur n'existe pas.");
    }

    $stmtDuplicate = $db->prepare("SELECT 1 FROM identites WHERE email = :email LIMIT 1");
    $stmtDuplicate->execute([':email' => $email]);
    if ($stmtDuplicate->fetchColumn()) {
        throw new RuntimeException("Cette adresse e-mail existe déjà.");
    }

    $stmtIdentity = $db->prepare("INSERT INTO identites (nom, prenom, email, tel)
                                  VALUES (:nom, :prenom, :email, :tel)");
    $stmtIdentity->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':tel' => $tel
    ]);

    $stmtUser = $db->prepare("INSERT INTO utilisateurs (id_identite, mdp_hash)
                              VALUES (:id_identite, :mdp_hash)");
    $stmtUser->execute([
        ':id_identite' => (int)$db->lastInsertId(),
        ':mdp_hash' => password_hash($password, PASSWORD_DEFAULT)
    ]);
    $idUtilisateur = (int)$db->lastInsertId();

    $stmtUserRole = $db->prepare("INSERT INTO utilisateur_role (id_utilisateur, id_role)
                                  VALUES (:id_utilisateur, :id_role)");
    $stmtUserRole->execute([
        ':id_utilisateur' => $idUtilisateur,
        ':id_role' => (int)$idRole
    ]);

    $db->commit();
    fwrite(STDOUT, "Compte administrateur créé pour {$email}.\n");
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
