# Lion Sport

Application web de gestion d'une salle de sport, réalisée avec FlightPHP, PHP,
Twig et SQLite. Le nom « Lion Sport » est celui utilisé dans le code ; le nom
officiel du projet reste à confirmer par le binôme.

## État du projet

Le dépôt contient le socle FlightPHP, l'authentification avec rôles, la gestion
des comptes et adhérents, ainsi que les parcours de formules, abonnements,
coachs, séances et réservations. Les adhérents peuvent souscrire à une formule
et réserver une séance avec un abonnement actif.

Les étapes restantes, les responsables et les critères de validation sont
décrits dans [le plan de développement et de branches](document/Plan-developpement-et-branches.md).

## Prérequis et lancement

- PHP 8.2 ou supérieur avec PDO SQLite.
- Composer et les dépendances du projet (`composer install`).
- Un fichier `.env` local contenant au minimum `DB_PATH`, chemin relatif depuis
  la racine du dépôt vers la base SQLite.
- Apache avec `mod_rewrite` activé et le répertoire `public/` comme racine web.

Le projet inclut un `docker-compose.yml`, mais son démarrage dépend d'éléments
externes déjà configurés (image Docker, réseaux et volumes). Vérifier ces
prérequis sur la machine avant d'utiliser `docker compose up`.

L'accès web attendu est `http://localhost:8080/` lorsque le conteneur Apache
écoute sur le port 8080. Ne pas publier le contenu du fichier `.env`.

## Routes présentes dans le code

| Méthode | Route | Fonction |
|---|---|---|
| GET | `/` | Accueil provisoire |
| GET, POST | `/connexion` | Formulaire et traitement de connexion |
| GET | `/deconnexion` | Déconnexion |
| GET | `/espace` | Espace adhérent connecté |
| GET | `/admin` | Tableau de bord administrateur |
| GET | `/admin/utilisateurs` | Création et archivage des comptes (administrateur seulement) |
| GET | `/gestion/clients` | Liste des adhérents |
| GET | `/gestion/clients/archives` | Archives avec recherche par nom, prénom ou téléphone |
| POST | `/gestion/clients/ajouter` | Création d'un adhérent |
| POST | `/gestion/clients/supprimer/@id` | Archivage (gestionnaire ou administrateur) |
| POST | `/gestion/clients/reactiver/@id` | Réactivation (gestionnaire ou administrateur) |
| GET, POST | `/gestion/formules` | Création et archivage des formules |
| GET, POST | `/gestion/abonnements` | Création, consultation et annulation des abonnements |
| GET, POST | `/gestion/coachs` | Création et archivage des coachs |
| GET, POST | `/gestion/seances` | Planification et archivage des séances |
| POST | `/espace/abonnements/ajouter` | Souscription par l'adhérent connecté |
| POST | `/espace/seances/@id/reserver` | Réservation d'une place |
| POST | `/espace/reservations/@id/annuler` | Annulation de sa réservation |

L'administrateur crée les comptes et attribue les rôles ; un compte adhérent
doit être lié à une fiche adhérent active. Les gestionnaires et administrateurs
gèrent les éléments métier sous `/gestion`, y compris l'archivage et la
réactivation des adhérents. L'archivage des comptes est réservé à
l'administrateur. Une réservation nécessite un
abonnement actif, une séance future non complète et aucune réservation active
existante pour ce même adhérent. La souscription enregistre la formule et ses
dates et n'autorise qu'un seul abonnement actif par adhérent ; aucun paiement
en ligne n'est intégré.

## Base de données

`migrations/001_init.sql` crée le schéma final et les données de démonstration
pour une nouvelle base. Après sauvegarde, une base existante déjà migrée avec
`002_roles_abonnements.sql` doit recevoir **une seule fois** :

```bash
sqlite3 -bail migrations/lion_sport.db < migrations/003_site_accounts_and_bookings.sql
```

Une base encore antérieure doit d'abord recevoir `002_roles_abonnements.sql`,
puis `003_site_accounts_and_bookings.sql`. La migration 003 ajoute le nom
d'affichage et l'archivage des comptes, l'archivage des séances et le statut
annulable des réservations, en préservant les données déjà présentes. Ne lancez
pas ces migrations sur une base neuve : utilisez `001_init.sql`.

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Adhérent (`utilisateur`) | `adherent@lionsport.com` | `adherent123` |
| Gestionnaire | `gestion@lionsport.com` | `gestion123` |
| Administrateur | `admin@lionsport.com` | `admin123` |

Ces comptes et mots de passe sont réservés au développement local. Changez-les
et désactivez les comptes de démonstration avant tout déploiement.

## Documentation

- [Thème et besoins métier](document/Theme.md)
- [Architecture](document/Architecture.md)
- [Plan de développement, répartition et branches](document/Plan-developpement-et-branches.md)
- [Suivi initial du niveau 1](Flightphp-Avancement-20260712.md)
- [Suivi générique du niveau 2](Flightphp-Avancement-20261208.md)

Le suivi de niveau 2 fourni initialement parle de produits et commandes. Il ne
correspond pas directement au thème salle de sport ; le plan de développement
ci-dessus est le document de référence pour les prochaines étapes.
