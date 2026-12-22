---
layout: default
title: Rapport
---

# Rapport de Projet : MathPath

> Document consolidé du projet.

> Date : 18 décembre 2026

#### Table des matières

- [Remerciements](#remerciements)
- [Introduction](#introduction)
- [Contexte du projet](#contexte-du-projet)
- [Cahier des charges](#cahier-des-charges)
- [Méthodologie de travail](#méthodologie-de-travail)
  - [Méthodologie Scrum](#méthodologie-scrum)
  - [Processus 2TUP](#processus-2tup)
  - [Design Thinking](#design-thinking)
- [Planification](#planification)
- [Branche fonctionnelle](#branche-fonctionnelle)
  - [Carte d'empathie](#carte-dempathie)
  - [Définition du problème](#définition-du-problème)
  - [Idéation](#idéation)
  - [Diagramme de cas d'utilisation](#diagramme-de-cas-dutilisation)
- [Branche technique](#branche-technique)
  - [Stack technologique](#stack-technologique)
  - [Architecture logicielle](#architecture-logicielle)
  - [Prototype (fonctionnalités, classes)](#prototype-fonctionnalités-classes)
- [Conception](#conception)
  - [Diagramme de classes](#diagramme-de-classes)
  - [Maquettes](#maquettes)
- [Réalisation](#réalisation)
  - [Interfaces](#interfaces)
- [Conclusion](#conclusion)

## Remerciements


## Introduction

Le **projet MathPath** est réalisé dans le cadre de la formation développeur au centre Solicode Tanger. Il vise à proposer une plateforme de cours de mathématiques destinée aux étudiants de première année universitaire.

Le Sprint 0 a porté sur le cadrage du produit, l'analyse des besoins des utilisateurs, la définition du backlog, la conception de l'interface et la réalisation d'une maquette interactive.

## Contexte du projet

Les cartes d'empathie disponibles décrivent les besoins de deux profils :

- **Sabiri, tuteur :** gère ses cours et ses liens à travers plusieurs outils, et souhaite réduire le travail manuel tout en limitant le partage non autorisé de ses ressources.
- **Amine, apprenant :** utilise des vidéos et des PDF, rencontre des liens indisponibles ou une connexion compliquée, et souhaite suivre sa progression et retrouver les retours du tuteur.

Ces éléments sont des hypothèses de travail tirées des cartes d'empathie. Leur validation avec des tuteurs et des apprenants reste à faire.

## Cahier des charges

La [note de cadrage](../docs/cadrage/note-cadrage.md) a été adaptée à ces besoins. Le périmètre documenté comprend l'organisation des cours, le partage des leçons et ressources, l'accès étudiant, la progression de base et le feedback du tuteur. Les paiements, la messagerie instantanée et toute garantie d'empêcher la copie des ressources sont exclus du périmètre initial.

## Méthodologie de travail

### Méthode Scrum

#### Méthode de travail

##### La méthode SCRUM

La méthodologie Scrum permet de gérer MathPath de manière progressive. Le projet est découpé en sprints, puis les besoins sont priorisés, réalisés, vérifiés et ajustés lors des revues.

**Travaux de ce sprint :**

- Adaptation du cadrage et de la vision produit à une plateforme de mathématiques.
- Création des cartes d'empathie, personas et du Product Backlog.
- Création du UI kit, du parcours utilisateur et de la maquette responsive.
- Vérification des recherches, filtres, thèmes et actions de navigation dans le navigateur.

**Organisation du projet en sprints :**

###### Sprint 0

- Cadrage du projet et finalisation de la vision produit.
- Conception du parcours de l'étudiant et de la page d'accueil.
- Réalisation de la maquette interactive destinée aux cours de mathématiques.
- Revue du 18 décembre 2026 et décision GO conditionnel.

###### Sprint 1 : cours et ressources

- Mise en place des matières de mathématiques.
- Gestion des cours et des leçons.
- Accès aux ressources PDF et aux exercices.


###### Sprint 2 : progression et feedback

- Suivi des leçons terminées.
- Affichage de la prochaine leçon.
- Commentaires du tuteur sur les exercices.
- Authentification et contrôle d'accès.


### Processus 2TUP


### Design Thinking

Les cartes d'empathie de Sabiri et Amine ont servi de base pour adapter le cadrage, la vision produit et les parcours proposés. Les hypothèses doivent encore être confrontées aux retours de tuteurs et d'apprenants.

## Planification


## Branche fonctionnelle

Le cadrage fonctionnel réalisé pendant ce sprint est centré sur l'organisation des cours et des ressources pour les tuteurs, ainsi que sur l'accès fiable, la progression et le feedback pour les apprenants.

### Carte d'empathie

Les cartes existantes font ressortir deux besoins principaux :

- Le tuteur souhaite limiter le temps passé à gérer des groupes, des accès et des liens répartis dans WhatsApp et Drive, tout en étant rassuré sur le partage de ses ressources.
- L'apprenant souhaite accéder facilement aux vidéos et aux PDF, comprendre sa progression et retrouver le feedback reçu.

Ces besoins ne constituent pas encore des résultats d'entretiens ou de tests réalisés pendant ce sprint.

### Définition du problème

Comment aider les tuteurs à organiser et partager leurs cours avec moins de gestion manuelle, tout en permettant aux apprenants d'accéder de façon fiable aux leçons, de suivre leur progression et de retrouver le feedback ?

### Idéation


### Diagramme de cas d'utilisation


## Branche technique

Ce sprint a documenté l'orientation technique du projet. Les fonctionnalités métier de la plateforme ne sont pas encore implémentées.

### Stack technologique

La stack conservée dans le [document technique](../docs/cadrage/stack-technique.md) comprend PHP, Laravel, MySQL, HTML, Tailwind CSS, JavaScript, une API JSON et PHPUnit ou Pest pour les tests.

La maquette actuelle utilise HTML, CSS et JavaScript. Elle ne dépend pas encore du backend Laravel, et les autres outils documentés pour les sprints suivants doivent être validés avant leur intégration.

### Architecture logicielle

L'architecture prévue sépare les modèles, repositories et services. Une API PHP devra transmettre les données des cours, matières, leçons, ressources et utilisateurs à l'interface. Cette architecture reste à implémenter.

### Prototype (fonctionnalités, classes)

La maquette de la page d'accueil est un prototype d'interface. Aucun modèle métier de matière, cours, leçon, progression ou feedback n'a été réalisé pendant le Sprint 0.

## Conception

Le UI kit, le parcours utilisateur et la page d'accueil ont été adaptés à l'identité visuelle et aux besoins de la plateforme.

### Diagramme de classes


### Maquettes

Le [UI kit](../docs/conception/ui-kit.md) applique les couleurs fournies : texte `#0e0506`, fond `#fcf3f4`, primaire `#d4424e`, secondaire `#e87f87` et accent `#e8525f`.

La [maquette de la page d'accueil](../docs/conception/maquettes/index.html) présente un catalogue de mathématiques pour les étudiants de première année. Elle comprend un cours à reprendre, l'indication de progression, la recherche, les filtres par matière, les liens vers les ressources et les points d'accès au feedback et à l'espace tuteur. Les cours et progressions affichés sont des exemples.

Les interactions de recherche et de filtrage, l'état sans résultat et sa réinitialisation, la navigation mobile et le changement de thème ont été vérifiés dans un navigateur. Cette vérification porte sur la maquette, pas sur une recette avec des utilisateurs.

## Réalisation

Pendant cette session, le travail de réalisation s'est concentré sur la maquette interactive MathPath et sur les documents associés au cadrage. La maquette présente un catalogue de mathématiques destiné aux étudiants de première année universitaire, avec recherche, filtres par matière et reprise d'un cours.

Aucune fonctionnalité métier n'a été implémentée pendant cette session. L'accès aux cours, la gestion des matières, les leçons, les ressources PDF, l'authentification, la progression et le feedback restent des travaux à réaliser dans les prochains sprints.

### Interfaces

- La maquette HTML de la page d'accueil est consultable séparément.
- Elle comprend la navigation, la recherche, les filtres, le thème clair/sombre et la remise à zéro.
- Elle ne constitue pas encore une interface reliée aux fonctionnalités métier Laravel.
- Les interfaces de gestion des cours, des leçons, des ressources et du feedback restent à réaliser.

## Conclusion

Le Sprint 0 a produit un cadrage, une vision produit, un UI kit, un parcours utilisateur et une maquette adaptés à une plateforme de mathématiques pour les étudiants de première année universitaire. Les fonctionnalités métier, les tests utilisateurs et la validation avec un tuteur et des étudiants restent à compléter dans les sprints suivants.
