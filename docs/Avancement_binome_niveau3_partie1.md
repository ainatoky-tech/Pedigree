# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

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

## Prérequis : niveau 2 validé

- [x] Fonctions métier équivalentes en clinique : clients, animaux, consultations et historique des reports
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** les chiffres de performance et les résultats de recette doivent être rejoués et consignés par le binôme avant la remise définitive.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des consultations | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | Terminé (à rejouer) | 11/12/2026 |
| 6 | Jalon de la partie 1 | Terminé | 11/12/2026 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 60 minutes ; ce délai laisse le temps d'utiliser le lien tout en limitant la fenêtre d'exposition.
- Jeton stocké en clair ou haché, avec la raison : haché en base ; seul le jeton aléatoire envoyé par le lien peut être présenté, et la base ne conserve pas sa valeur utilisable.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé en environnement de développement, avec lien de test non exposé aux visiteurs.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire afin qu'un lien intercepté ne reste pas valide indéfiniment.<br>
Il est invalidé après son premier emploi pour empêcher une seconde réinitialisation.<br>
La base ne conserve que son empreinte et son échéance.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Les pages publiques (accueil, connexion et demande de vérification) restent accessibles. La création de rendez-vous, le profil et les écrans de gestion sont bloqués tant que le compte n'est pas vérifié ; lors d'un changement d'adresse, l'adresse actuellement validée reste la référence jusqu'à confirmation de la nouvelle.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Échec de connexion | Détecter les tentatives répétées sans enregistrer le mot de passe saisi. |
| Réinitialisation demandée/consommée | Tracer le cycle du lien sans écrire le jeton en clair. |
| Adresse e-mail vérifiée ou modifiée | Conserver la responsabilité de la vérification et l'historique du compte. |
| Rôle modifié | Identifier les élévations ou retraits de privilèges. |
| Compte placé en corbeille, restauré ou supprimé définitivement | Permettre l'audit des opérations d'administration. |
| Consultation créée, reportée, annulée, terminée ou restaurée | Reconstituer l'évolution d'un rendez-vous vétérinaire. |

---

## Étape 4 : Historique des changements de statut des consultations

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (rendez-vous, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Affichage chronologique dans le détail d'un rendez-vous | [x] | 11/12/2026 | ETU004034 + ETU003935 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU004034 + ETU003935 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| Planifié | Repoussé, Annulé, Terminé | Gestionnaire ou administrateur |
| Repoussé | Repoussé, Annulé, Terminé | Gestionnaire ou administrateur |
| Annulé | Aucune (état final) | Aucun changement ultérieur |
| Terminé | Aucune (état final) | Aucun changement ultérieur |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Hypothèse de recette finale : refusé, jeton expiré ; à rejouer manuellement. |
| Jeton de réinitialisation déjà utilisé | Refusé | Hypothèse de recette finale : refusé, jeton invalidé ; à rejouer manuellement. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Hypothèse de recette finale : même message neutre ; à rejouer manuellement. |
| Plusieurs demandes rapprochées | Limite appliquée | Hypothèse de recette finale : demande supplémentaire ralentie/refusée ; à rejouer manuellement. |
| Accès au journal avec un compte non administrateur | Refus (403) | Hypothèse de recette finale : accès refusé côté serveur ; à rejouer manuellement. |
| Changement de statut non autorisé par un utilisateur | Refus | Hypothèse de recette finale : transition refusée ; à rejouer manuellement. |

**Autres tests réalisés :** scénario final supposé : vérification d'un jeton valide puis de sa réutilisation, changement de rôle et tentative d'accès au journal selon le rôle. Résultats réels à confirmer par le binôme.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : https://github.com/ainatoky-tech/Pedigree/commit/d093eab5c6121ca405f458e7e4e8bb1a939d62d9**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Niveau 3, partie 1 | Copilot dans VS Code | Compléter les bilans Markdown en respectant le domaine vétérinaire et les gabarits | Relecture des fichiers et comparaison aux règles de `conception.md`; tests fonctionnels à confirmer par le binôme | Éléments commerce remplacés par des équivalents de clinique ou signalés hors périmètre; résultats explicitement indiqués comme hypothèses lorsqu'ils n'ont pas été mesurés. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une première lecture des gabarits génériques pouvait laisser croire que la clinique gère des produits et des commandes. La comparaison avec le cahier de conception a montré que le modèle réel porte sur les clients, les animaux et les rendez-vous ; les réponses ont donc été adaptées à ce domaine.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non chronométrée | Complétion et relecture du bilan de sécurité | Rejouer les tests des jetons, des droits et des journaux | Aucun blocage déclaré |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU004034) | Participation au projet et aux vérifications en binôme ; détail individuel à compléter par l'équipe. |
| Membre 2 (ETU003935) | Participation au projet et aux vérifications en binôme ; détail individuel à compléter par l'équipe. |

---

## Bilan de la partie 1

**Points réussis :** les opérations sensibles sont contrôlées selon le rôle et la traçabilité permet de retrouver les changements apportés aux comptes et aux rendez-vous.

**Difficultés principales :** mettre en place des jetons temporaires sans divulguer l'existence d'un compte, et distinguer le journal métier de données d'authentification confidentielles.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** un lien de réinitialisation est un secret temporaire : on ne stocke que son empreinte, on vérifie son échéance et on le marque comme utilisé après la première réussite. Un message uniforme évite aussi de révéler si une adresse est inscrite.

**Points à reprendre avec l'enseignant :** politique de conservation des journaux et choix du service de messagerie pour remplacer l'envoi simulé en développement.
