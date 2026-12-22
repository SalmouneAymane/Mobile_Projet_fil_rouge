---
marp: true
theme: default
size: 16:9
paginate: true
style: |
  section {
    font-family: "Aptos", "Segoe UI", sans-serif;
    background: #fcf3f4;
    color: #0e0506;
    padding: 48px 64px;
  }
  h1, h2 {
    color: #d4424e;
  }
  h1 {
    font-size: 2.4em;
  }
  h2 {
    font-size: 1.8em;
    margin-bottom: 0.7em;
  }
  ul {
    font-size: 1.15em;
    line-height: 1.55;
  }
  section.title-slide {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: 12px;
    padding: 32px 48px 40px;
  }
  section.title-slide .brand-row {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 28px;
    width: 100%;
    margin: 8px 0 18px;
  }
  section.title-slide .brand-row img {
    max-height: 88px;
    width: auto;
    object-fit: contain;
  }
  section.image-only {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 24px;
  }
---

<!-- _class: title-slide -->

# Plateforme d'apprentissage en ligne

<div class="brand-row">
  <img src="ofppt.png" alt="Logo OFPPT" />
  <img src="solicode.png" alt="Logo SOLICODE" />
</div>

**Bilan du sprint : cadrage, conception et socle technique**

Aymane Salmoune<br>
Encadrant : ES-Sarraj Fouad

---

## Remerciements


---

## Introduction

Ce support présente les travaux réalisés pendant le sprint actuel. Les fonctionnalités métier et les retours du tuteur et de l'apprenant ne sont pas présentés comme achevés.

---

## Contexte du projet

- **Tuteur (Sabiri) :** souhaite mieux organiser ses cours et réduire la gestion manuelle des groupes, ressources et liens.
- **Apprenant (Amine) :** souhaite accéder simplement aux vidéos et PDF, voir sa progression et retrouver le feedback du tuteur.
- Ces besoins proviennent de cartes d'empathie existantes et restent à valider avec les utilisateurs.

---

<!-- _class: image-only -->

## Méthode de travail

Travail réalisé autour du cadrage du produit, de la conception d'une première page d'accueil et de la mise en place d'un socle Laravel.

---

<!-- _class: image-only -->

## Scrum

### Travaux du sprint

- Cadrage et vision produit adaptés à la plateforme d'apprentissage.
- UI kit, parcours utilisateur et maquette de page d'accueil.
- Socle Laravel, route `/hello`, test ciblé et build Vite vérifiés.

### Revue

Retours, participants, date et décision de revue :


---

<!-- _class: image-only -->

## Processus 2TUP


---

<!-- _class: image-only -->

## Design Thinking

Les cartes d'empathie de Sabiri et Amine ont servi de base au cadrage et à la conception. Aucune séance de validation avec le tuteur et l'apprenant n'est renseignée dans ce bilan.

---

## Branche fonctionnelle

Le périmètre documenté concerne l'organisation des cours et des ressources, l'accès apprenant, la progression de base et le feedback du tuteur.

---

## Carte d'empathie

- **Tuteur :** beaucoup de gestion manuelle avec WhatsApp et Drive; préoccupations sur l'accès et le partage des contenus.
- **Apprenant :** accès perturbé par des liens indisponibles et une connexion peu pratique; besoin de visibilité sur ses leçons et les retours reçus.
- Ces éléments sont des hypothèses à valider, et non des résultats de tests utilisateurs.

---

## Définition du problème

Comment aider les tuteurs à organiser et partager leurs cours avec moins de gestion manuelle, tout en donnant aux apprenants un accès fiable aux leçons, une progression compréhensible et un accès simple au feedback ?

---

## Idéation


---

<!-- _class: image-only -->

## Diagramme de cas d'utilisation


---

## Stack technologique

### Orientation documentée

- **Backend :** PHP et Laravel
- **Base de données :** MySQL
- **Frontend :** Blade, Tailwind CSS, Preline UI et Alpine.js
- **Build :** Vite
- **Mobile :** NativePHP, à confirmer par un prototype technique
- **Tests :** PHPUnit ou Pest

### Socle vérifié

- Laravel 13 et PHP 8.5 installés dans `src/`.
- Route `/hello` enregistrée.
- Test `HelloWorldTest` : **1 test réussi, 4 assertions**.
- Assets Vite compilés.

---

<!-- _class: image-only -->

## Architecture

Le socle vérifié comprend le parcours initial route Laravel → contrôleur → vue Blade via `/hello`. L'architecture métier des cours, ressources et comptes reste à concevoir.

---

## Maquettes

- UI kit adapté aux couleurs `#0e0506`, `#fcf3f4`, `#d4424e`, `#e87f87` et `#e8525f`.
- Page d'accueil apprenant avec cours à reprendre, progression, recherche et filtres de cours.
- Menu mobile, thème clair/sombre, filtrage et remise à zéro essayés dans le navigateur.
- Données de cours et de progression illustratives; maquette non reliée aux fonctionnalités Laravel.

---

<!-- _class: image-only -->

## Diagramme de classes


---

## Réalisation

- `php artisan test --filter=HelloWorldTest` : **1 test réussi, 4 assertions**.
- `npm run build` : assets Vite compilés.
- La route `/hello` fonctionne dans le socle Laravel.
- Les parcours de cours, l'authentification, la progression et le feedback ne sont pas encore implémentés.

---

## Conclusion

Le sprint a permis de préparer le cadrage, la conception de la page d'accueil et le socle technique de la plateforme. La validation avec le tuteur et l'apprenant ainsi que le développement des fonctionnalités métier restent à compléter.
