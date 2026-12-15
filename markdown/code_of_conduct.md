# Test du tout : 
```bash
cd /var/www/html/backend
composer install

# À exécuter uniquement pour créer une base neuve.
php bin/install-schema.php
# Migration idempotente pour la base existante.
php bin/migrate-client-cabinets.php

read -s -p "Mot de passe administrateur (10 caractères minimum) : " PEDIGREE_ADMIN_PASSWORD
echo
# password123
export PEDIGREE_ADMIN_PASSWORD
php bin/create-admin.php
#Nom : moi
#Prénom : moi
#E-mail : moi@gmail.com
#Téléphone : 125-556-96
#Compte administrateur créé pour moi@gmail.com.

unset PEDIGREE_ADMIN_PASSWORD

php bin/seed-demo.php
php bin/seed-test-data.php
```

L'accès se fera sur `localhost:8080/login`. Les comptes de test ont chacun leurs propres animaux et consultations.

pour l'accès à la base il faut que la db.sqlite soit 
```bash
root@22104a22bea0:/var/www/html/backend/config# ls -la
total 112
drwxrwsr-x 1 root www-data  4096 Dec 15 07:31 .
drwxrwxrwx 1 root root      4096 Dec 15 06:33 ..
-rw-rw-r-- 1 root www-data 94208 Dec 15 07:31 db.sqlite
```