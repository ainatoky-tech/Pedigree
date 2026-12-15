# Test du tout : 
```bash
cd /var/www/html/backend
composer install

php bin/install-schema.php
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

l'accès se fera sur localhost:8080/login