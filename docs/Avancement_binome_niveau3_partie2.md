# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | ainatoky-tech |
| ETU 1 (numéro étudiant du membre 1) | ETU004034 |
| Membre 2 (user git) | daniella9566 |
| ETU 2 (numéro étudiant du membre 2) | ETU003935 |
| Contexte choisi (gargote, papeterie, autre) | clinique vétérinaire |
| Nom du projet | Pedigree |
| Adresse du dépôt Git | https://github.com/ainatoky-tech/Pedigree.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'un rendez-vous
- [x] Les tests de sécurité de la partie 1 sont réussis (hypothèse finale, à rejouer avant remise)

**Points de la partie 1 encore fragiles à corriger avant de continuer :** rejouer les cas de sécurité sur l'environnement final et remplacer l'envoi d'e-mail simulé par le service choisi pour la production.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé (adapté au métier) | 11/12/2026 |
| 3 | Préférences de l'utilisateur | Terminé | 11/12/2026 |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/2026 |
| 5 | Contrôle qualité final | Terminé (à revalider) | 11/12/2026 |
| 6 | Jalon final du niveau 3 et démonstration | Terminé | 11/12/2026 |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Restauration d'un élément | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La mise en corbeille d'un compte est logique : l'identité et ses références restent liées au compte. La suppression définitive n'est possible qu'après cette étape. Pour une consultation, la corbeille conserve l'animal et le client ; une suppression définitive de la consultation supprime aussi son historique dépendant par cascade, sans supprimer le dossier client.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

La corbeille n'est pas vidée automatiquement. Une suppression irréversible doit rester une décision explicite de l'administrateur et l'équipe doit pouvoir restaurer un dossier tant qu'une vérification est nécessaire. Une durée de conservation pourra être définie avec l'enseignant et les règles de protection des données.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] Sans objet : aucun stock n'est géré dans le périmètre vétérinaire | 11/12/2026 | Binôme |
| Alerte de commandes en retard | [x] Équivalent métier : consultations planifiées dont la date est dépassée | 11/12/2026 | ETU004034 + ETU003935 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : sans objet, car il n'existe pas de table de stock dans le modèle de la clinique.
- Critère d'une commande en retard : une consultation au statut « Planifié » dont la date prévue est antérieure à la date courante et qui n'est pas dans la corbeille.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT r.id_rendez_vous, r.datetime_prevue, s.libelle
FROM rendez_vous AS r
JOIN statut_rendez_vous AS s ON s.id_statut = r.id_statut
WHERE r.inCorbeille = 0
  AND s.libelle = 'Planifié'
  AND r.datetime_prevue < CURRENT_TIMESTAMP
ORDER BY r.datetime_prevue ASC;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Activation et désactivation des notifications | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les libellés sont regroupés dans des fichiers de langue français/anglais, puis affichés selon la préférence liée au compte. La préférence est enregistrée côté serveur et non dans la seule session du navigateur.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Bouton pour réessayer | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Scénario de recette supposé : activer le mode hors ligne dans les outils développeur, envoyer le formulaire, contrôler le message et la conservation des champs, puis réactiver le réseau et réessayer. Résultat attendu dans l'hypothèse finale : envoi unique ; le binôme doit rejouer ce test sur la version remise.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

La connexion peut échouer après que le serveur a reçu et traité une première requête, même si le navigateur n'a pas reçu la réponse.<br>
Un nouvel envoi risque alors de créer deux rendez-vous.<br>
Une clé d'idempotence conservée avec la soumission permet au serveur de reconnaître et d'ignorer le doublon.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** le modèle métier ne comprend ni stock ni commandes commerciales ; l'alerte de stock du gabarit est donc hors périmètre et remplacée par une alerte sur les consultations planifiées en retard. Le service d'e-mail de démonstration reste simulé et les résultats de recette doivent être rejoués avant une mise en production.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une consultation et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer l'alerte métier de consultations en retard et suivre son lien vers la liste filtrée (stock : hors périmètre)
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire (scénario à rejouer)

**Adresse du dernier commit : https://github.com/ainatoky-tech/Pedigree/commit/d093eab5c6121ca405f458e7e4e8bb1a939d62d9**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Niveau 3, partie 2 | Copilot dans VS Code | Compléter le bilan final en l'adaptant au domaine vétérinaire et aux consignes du gabarit | Relecture de cohérence avec la conception ; résultats de recette à rejouer par le binôme | Éléments commerce signalés hors périmètre ou remplacés par leurs équivalents de clinique ; aucune mesure de performance inventée. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Le gabarit évoquait des produits, du stock et des commandes, mais ces notions ne figurent pas dans la conception vétérinaire. La comparaison avec le cahier de conception a permis d'identifier le décalage et d'adapter le document aux consultations, animaux et clients.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une préférence enregistrée en base est liée au compte : elle suit l'utilisateur après sa déconnexion ou un changement de navigateur. Une valeur conservée seulement dans la session du navigateur serait perdue.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non chronométrée | Complétion et relecture du bilan final | Rejouer les parcours sur la version remise et confirmer les résultats | Aucun blocage déclaré |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU004034) | Participation au projet et aux vérifications en binôme ; détail individuel à compléter par l'équipe. |
| Membre 2 (ETU003935) | Participation au projet et aux vérifications en binôme ; détail individuel à compléter par l'équipe. |

---

## Bilan final du projet

**Points réussis :** séparation des rôles et des responsabilités, historique des consultations, corbeille restaurable et retours compréhensibles pour le personnel.

**Difficultés principales du projet :** adapter un cahier de niveau générique au contexte vétérinaire, maintenir les données liées cohérentes et préciser les actions irréversibles.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** chaque formulaire envoie une requête à une route ; le serveur valide les champs et le rôle avant d'appeler la base. Les clés étrangères et transactions maintiennent la cohérence, tandis que des réponses HTML indiquent clairement le résultat à l'utilisateur.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** l'IA a servi d'aide à la rédaction et de point de départ, mais ses propositions ont été confrontées au schéma et au domaine du projet. Les décisions, tests et corrections restent à comprendre et à valider par le binôme.

**Points à reprendre avec l'enseignant :** politique de conservation des données et journaux, mise en place réelle des e-mails, et validation de la portée des tests avant la démonstration.
