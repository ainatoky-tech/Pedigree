# Conception : projet Pedigree
Une petite structure souhaite une application web pour gérer ses service.  

## Rêgle utilisateur imposé :
Visiteur : personne non connectée  
Utilisateur : employé saisisant les rendez-vous  
Gestionnaire : responsable de l'activité  
Administrateur : responsable des comptes(utilisateur, gestionnaire) et des droits(tels personnen à droit de faire ceci)

**fonctionnement :**
- l'utilisateur employer saisie plusieurs rendez vous  
le rendez-vous est enregistrer et est envoyer sur le tableau de bord du gestionnaire  

- l'utilisateur gestionnaire lui gère les différents opération lié à un rendez vous 
    - annulation 
    - suppression d'un rendez-vous terminé
    - mettre à jours un rendez-vous si repoussé pour un client
    - consultation terminé 

- L'utilisateur admin , gère les comptes 
    - création 
    - suppression (en deux phase mise en corbeille puis suppression définitive)
    - consultation terminé
- L'utilisateur permet de changé le rôle de chaque utilisateur (employer ,gestionnaire) pour lui faire passé un cran au dessus et ammélioré leurs droit  


**quelque définition :**  
**rendez-vous** : une date et une heure , cabinet de consultation, médecin en charge , les coordonnées du client .  
Un médecin peux avoir plusieur rendez vous 

- 

## Côté base de donnée :
**Identite** : nom , prenom, email, tel
**utilisateur** : id_utilisateur, id_identite, mdp, created_at , deleted_at
**utilisateur_role** : id_utilisateur, id_role
**rendez-vous** : id_identite, id_medecin, cabinet, datetime_prevue, id_statut , inCorbeille(si true apparaît dans la corbeille, sinon on l'affiche avec les autres)
**statut_rendez-vous** : id, libelle
**report rendes-vous** : id_report , id_rendez_vous , date_consultation_origine , date_report, date_modification
**role** : id, libelle
**medecin** : id_medecin , id_identite 
**client** : id_client, id_identite
**animal** : id_animal ,id_client , nom_animal ,id_species
**espece** : id_species , titre
**journal_audit** : id_journalisation , id_rendez_vous , action(creer, annullée , reporté, en corbeille , restaurer), date_action

## Affichage :
**Gestionnaire :** 
- filtre
    - par médecin : pour voir les consultations qu'il possède et leur état.  
        filtre dans le filtrage par médecin   
        - par statut consultation
        - par cabinet 
        
- recherche par mot clé : 
    - par nom de médecin
    - par nom client
- filtre par date (entre deux date pour faciliter le truc)

- un journal de tout les actions sur une consultation : terminé , repoussé, annulée, et date de report de consultation où de fin de consultation(même date que celui de l'ordonnance / de celui qui correspond au report)
    - un filtre pour terminé , repoussé 
    - un bouton pour mettre les consultations terminé et repoussé dans la corbeille

- dans le tout ajouté une page de consultations reporté avec les même filtre précédent et le recherche par mot clé 

- lorsqu'on clique sur une des consultations on voit ces caractéristiques : 
    - fiche patient + animaux 
    - nom , prenom (medecin)
    - cabinet 
    - date de consultation prévue ,
    - date de consultation report (ici il se peux qu'il y ait plusieur report) marqué en gras la date

- une corbeille pour voir la liste des consultations terminée ou repoussé 
    - un bouton de suppression définitive (supprimer)
    - un bouton de restauration (restaurer)

**administrateur :**
- voir une liste de tout les employé et gestionnaire 
- voir un bouton à côté d'eux de mise à jours des rôles des employés seulement
- faire un filtre qui s'occupe de discerné employer et gestionnaire 
- mettre un bouton de suppression qui met d'abord l'employer / gestionnaire dans la corbeille avec une date de suppression (la date de suppression :le deleted_at)
- mettre un bouton de suppression et de restoration sur les employer /gestionnaire dans la corbeille 
- une fiche détaillé des utilisateurs : fiche d'identité , roles , date de creation (ici il sera confondu avec l'entrée en service pour faciliter les choses)

## Rêgle de gestion
- la suppression se fait en deux temps mettre à la corbeille , ensuite supprimer / restaurer
- lors du report de consultation , on n'update pas la date de la précédente consultation mais on ajoute une date de report qui se répercute dans la journalisation et apparaît dans la fiche détaillé d'un rendez vous 

## justificatif :
table identité : mutualisation de tout coordonnée physique dans une tables pour normaliser , et eviter la redondance des nom prenom et de la fiche identité d'une quelconque poste 
table report rendes-vous : pour respecter le fait de voir la date de consultation initale , et lister permettre de lister les dates de report en passe si le client le repousse sans cesse 

