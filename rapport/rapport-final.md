---
layout: default
title: Rapport
---

# Rapport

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

Ce rapport conserve la structure prévue pour le rapport du projet et renseigne uniquement les travaux réalisés pendant le sprint actuel. Le sprint a porté sur le cadrage d'une plateforme d'apprentissage en ligne, l'adaptation de ses documents de conception, la création d'une maquette de page d'accueil et la vérification d'un socle Laravel.

## Contexte du projet

Les cartes d'empathie disponibles décrivent les besoins de deux profils :

- **Sabiri, tuteur :** gère ses cours et ses liens à travers plusieurs outils, et souhaite réduire le travail manuel tout en limitant le partage non autorisé de ses ressources.
- **Amine, apprenant :** utilise des vidéos et des PDF, rencontre des liens indisponibles ou une connexion compliquée, et souhaite suivre sa progression et retrouver les retours du tuteur.

Ces éléments sont des hypothèses de travail tirées des cartes d'empathie. Leur validation avec des tuteurs et des apprenants reste à faire.

## Cahier des charges

La [note de cadrage](../docs/cadrage/note-cadrage.md) a été adaptée à ces besoins. Le périmètre documenté comprend l'organisation des cours, le partage des leçons et ressources, l'accès étudiant, la progression de base et le feedback du tuteur. Les paiements, la messagerie instantanée et toute garantie d'empêcher la copie des ressources sont exclus du périmètre initial.

## Méthodologie de travail

### Méthodologie Scrum

#### Méthode de travail

##### La méthode SCRUM

Le travail du sprint a été organisé autour de livrables de cadrage, de conception et de mise en place technique. Les dates, participants et résultats d'une revue avec les utilisateurs ne sont pas renseignés dans ce rapport.

**Travaux de ce sprint :**

- Adaptation du cadrage et de la vision produit à la plateforme d'apprentissage.
- Création du UI kit, du parcours utilisateur et de la maquette de la page d'accueil.
- Installation et vérification d'un socle Laravel dans `src/`.

**Organisation du projet en sprints :**

###### Sprint 0

- Cadrage du projet et adaptation de la vision produit.
- Conception du parcours et de la page d'accueil apprenant.
- Mise en place du socle Laravel, de la route `/hello` et du test ciblé.

###### Sprint 1


###### Sprint 2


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

Ce sprint a documenté une orientation technique et préparé un socle Laravel. Les fonctionnalités métier de la plateforme ne sont pas encore implémentées.

### Stack technologique

La stack conservée dans le [document technique](../docs/cadrage/stack-technique.md) est Laravel/PHP, MySQL, Tailwind CSS, Preline UI, Alpine.js, NativePHP pour une expérience Android à valider, et PHPUnit ou Pest pour les tests.

Dans le code de `src/`, Laravel 13 et PHP 8.5 sont installés. Les assets Vite ont été compilés. La présence des autres outils dans le document de stack décrit l'orientation envisagée et ne signifie pas qu'ils sont tous intégrés ou validés dans l'application.

### Architecture logicielle

Le socle Laravel contient une route `/hello` reliée à un contrôleur et à une vue Blade. Cette vérification couvre le parcours initial route-contrôleur-vue ; l'architecture métier des cours, des ressources, des comptes et de la progression reste à concevoir.

### Prototype (fonctionnalités, classes)

La maquette de la page d'accueil est un prototype d'interface. Aucun modèle métier de cours, de leçon, de progression ou de feedback n'a été réalisé pendant ce sprint.

## Conception

Le UI kit, le parcours utilisateur et la page d'accueil ont été adaptés à l'identité visuelle et aux besoins de la plateforme.

### Diagramme de classes


### Maquettes

Le [UI kit](../docs/conception/ui-kit.md) applique les couleurs fournies : texte `#0e0506`, fond `#fcf3f4`, primaire `#d4424e`, secondaire `#e87f87` et accent `#e8525f`.

La [maquette de la page d'accueil](../docs/conception/maquettes/index.html) présente un parcours apprenant avec reprise d'un cours, indication de progression, recherche et filtres de cours, ainsi que des points d'accès au feedback et à l'espace tuteur. Les cours et progressions affichés sont des exemples.

Les interactions de recherche et de filtrage, l'état sans résultat et sa réinitialisation, la navigation mobile et le changement de thème ont été vérifiés dans un navigateur. Cette vérification porte sur la maquette, pas sur une recette avec des utilisateurs.

## Réalisation

Le socle technique a été vérifié avec un test ciblé et un build des assets. Les fonctionnalités métier prévues dans le cadrage restent à réaliser.

### Interfaces

- La route `/hello` est enregistrée dans `src/`.
- `HelloWorldTest` passe : **1 test et 4 assertions**.
- `npm run build` compile les assets Vite.
- La maquette HTML de la page d'accueil est consultable séparément ; elle ne constitue pas encore une interface reliée aux fonctionnalités métier Laravel.

## Conclusion

Ce sprint a produit un cadrage, une vision produit, un UI kit, un parcours utilisateur et une maquette adaptés à une plateforme d'apprentissage en ligne. Le socle Laravel, la route `/hello`, le test ciblé et le build Vite ont également été vérifiés. Les fonctionnalités métier et la validation avec un tuteur et un apprenant restent à compléter.
