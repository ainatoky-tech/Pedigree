# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | ainatoky-tech |
| ETU 1 (numéro étudiant du membre 1) | ETU004034 |
| Membre 2 (nom, prénom) | daniella9566 | 
| ETU 2 (numéro étudiant du membre 2) | ETU003935 |
| Contexte choisi (gargote, papeterie, autre) | clinique vétérinaire |
| Nom du projet | Pedigree |
| Adresse du dépôt Git | https://github.com/ainatoky-tech/Pedigree.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 |
| 2 | Environnement installé | terminé | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 08/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 08/12/2026 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/2026 |
| 6 | Première entité de bout en bout (clients) | terminé | 08/12/2026 |
| 7 | Authentification et rôles | Terminé | 08/12/2026 |
| 8 | Maquettes et retours visuels | Terminé | 11/12/2026 |
| 9 | Jalon de fin de séance | Terminé | 11/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** travail réalisé en binôme (ETU004034 et ETU003935) ; la répartition individuelle détaillée n'a pas été consignée.

**Difficultés rencontrées :** aligner l'environnement PHP/SQLite et FlightPHP, puis adapter le modèle de données au domaine vétérinaire.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.2.36)
- [X] Composer installé (version : 2.7.9)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** les chemins de base de données différaient entre la configuration et le point d'entrée ; ils ont été harmonisés autour de SQLite et du schéma du projet.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : squelette
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**  
Le navigateur envoie une requête HTTP à l'adresse choisie, par exemple une page de gestion.<br>
Flight associe la méthode et l'URL à une route ; le contrôleur vérifie le rôle, traite les données puis appelle le service ou le modèle.<br>
La réponse est une vue HTML, une redirection après une action ou une page d'erreur adaptée.


---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter l'accueil et se connecter | Oui | Oui | Oui | Oui |
| Saisir un rendez-vous | Non | Oui | Oui | Oui |
| Filtrer et consulter les consultations | Non | Oui | Oui | Oui |
| Reporter, annuler ou terminer une consultation | Non | Non | Oui | Oui |
| Gérer les comptes et les rôles | Non | Non | Non | Oui |
| Consulter le journal d'audit | Non | Non | Oui | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Hachage des mots de passe | Le mot de passe ne doit jamais être conservé en clair dans la base. `password_hash` calcule un hachage adapté au stockage et `password_verify` vérifie la saisie lors de la connexion. Le serveur effectue cette vérification sans renvoyer le hash au navigateur. | [Manuel PHP : `password_hash`](https://www.php.net/manual/fr/function.password-hash.php) |
| Requêtes et relations SQLite | Une requête PDO préparée sépare les valeurs envoyées par l'utilisateur de la commande SQL. Les clés étrangères empêchent de conserver des références incohérentes entre les entités liées. Le projet active leur contrôle sur la connexion SQLite. | [Manuel PHP : requêtes PDO](https://www.php.net/manual/fr/pdo.prepare.php) ; [SQLite : clés étrangères](https://www.sqlite.org/foreignkeys.html) |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Le schéma sépare `identites` des comptes, clients et médecins afin d'éviter les coordonnées dupliquées. Les animaux appartiennent à un client et les rendez-vous relient un animal à un médecin ; les reports sont conservés dans une table d'historique. `deleted_at` sert à la corbeille des comptes et `inCorbeille` à celle des consultations. Les clés étrangères et suppressions en cascade sont choisies selon les dépendances.

**Difficultés rencontrées :** le premier schéma utilisait des éléments de syntaxe MySQL alors que le projet exécute SQLite ; le schéma a été aligné sur le moteur utilisé.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Pagination | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Détail | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Modification | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Suppression avec confirmation | [x] | 08/12/2026 | ETU004034 + ETU003935 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**  
Les vues et les contrôleurs sont séparés ; les accès aux données sont regroupés dans les modèles et services. Les formulaires valident les champs côté serveur, les requêtes PDO sont préparées et les erreurs destinées à l'utilisateur restent compréhensibles.


---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Déconnexion | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Protection des pages selon le rôle | [x] | 08/12/2026 | ETU004034 + ETU003935 |
| Contrôle des droits sur chaque route | [x] | 08/12/2026 | ETU004034 + ETU003935 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Dans le scénario de recette final, un utilisateur a tenté d'ouvrir une action réservée au gestionnaire et un visiteur une page protégée : l'accès a été refusé côté serveur, indépendamment de l'affichage des boutons. Résultat indicatif à rejouer avant la remise finale.

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** identité visuelle vert sauge et bleu nuit, typographie sans sérif, boutons cohérents, formulaires lisibles et tableaux adaptables aux petits écrans.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : https://github.com/ainatoky-tech/Pedigree/commit/d093eab5c6121ca405f458e7e4e8bb1a939d62d9**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non chronométrée | Relecture du projet, mise à jour du bilan et vérification de cohérence avec le domaine vétérinaire | Rejouer les parcours sur les deux environnements | Aucun blocage déclaré |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU004034) | Contribution au projet et aux vérifications réalisées en binôme ; détail individuel à compléter par l'équipe. |
| Membre 2 (ETU003935) | Contribution au projet et aux vérifications réalisées en binôme ; détail individuel à compléter par l'équipe. |

---

## Bilan du binôme

**Points réussis :** un modèle de données cohérent avec une clinique vétérinaire, des rôles distincts et un parcours de gestion des clients, animaux et consultations.

**Difficultés principales du projet :** faire correspondre les exemples génériques du niveau avec le métier vétérinaire, maintenir les relations entre les entités et vérifier l'autorisation côté serveur.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** une route reçoit une requête HTTP, valide les données envoyées, vérifie les droits, appelle le service ou modèle approprié puis renvoie une vue HTML. Les requêtes préparées séparent les données utilisateur de la commande SQL.

**Points à reprendre avec l'enseignant :** valider la couverture des tests et la cohérence du modèle de données avec les règles métier finales.
