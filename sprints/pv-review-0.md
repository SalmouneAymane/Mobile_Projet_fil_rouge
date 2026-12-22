# Compte rendu de Sprint Review 0 — MathPath

## 1. Informations sur la revue

- **Sprint :** Sprint 0 — Cadrage du produit et validation de la maquette
- **Date :** Vendredi 18 décembre 2026
- **Format :** Présentation des livrables du projet et démonstration de la maquette interactive
- **Participants :** Product Owner (encadrement), Scrum Master et équipe de réalisation
- **Objectif du Sprint :** Finaliser le cadrage de MathPath, confirmer les principaux besoins des étudiants et du tuteur, valider la maquette et préparer les priorités du premier incrément.

## 2. Livrables présentés

### Cadrage du produit

La [vision produit](../docs/produit/vision-produit.md), les [personas](../docs/analyse/personas.md) et la [carte d'empathie](../docs/analyse/empathie.md) ont été examinées avec l'équipe. Elles confirment que la plateforme doit principalement aider les étudiants de première année universitaire à retrouver des cours de mathématiques organisés et permettre au tuteur de centraliser ses ressources.

Les matières prioritaires retenues sont l'analyse, l'algèbre, l'algèbre linéaire, les probabilités et les statistiques. La préparation aux examens reste une fonction de soutien liée aux cours.

### Product Backlog

Le [Product Backlog](../scrum/product-backlog.md) a été relu avec une priorisation MoSCoW. Les éléments indispensables concernent :

- l'affichage du catalogue de cours ;
- la recherche et le filtrage par matière ;
- l'ouverture des leçons ;
- l'accès aux PDF et aux ressources ;
- le suivi de progression ;
- la gestion des matières et des cours par le tuteur ;
- l'authentification des utilisateurs.

Le paiement, l'application native et les fonctions avancées d'analyse ou d'intelligence artificielle ont été placés hors du périmètre initial.

### Maquette interactive

La démonstration porte sur [la maquette MathPath](../docs/conception/maquettes/index.html). Elle présente un catalogue orienté première année universitaire, un aperçu de la progression, les cours en cours, les filtres de matières et les zones d'aide ou de retour vers les ressources.

## 3. Scénarios de validation

- **Découverte :** Un étudiant arrive sur la page d'accueil et comprend immédiatement que MathPath propose des cours de mathématiques pour sa première année.
- **Recherche :** L'étudiant saisit un mot-clé pour trouver rapidement un cours ou une notion.
- **Filtrage :** L'étudiant sélectionne une catégorie telle que Calcul, Algèbre ou Probabilités.
- **Choix d'un cours :** L'étudiant consulte le titre, le nombre de leçons, les ressources proposées et le nom du tuteur.
- **Reprise :** L'étudiant identifie le cours en cours et la prochaine leçon à étudier.
- **Responsive :** La disposition reste lisible sur ordinateur et passe sur une présentation adaptée aux écrans mobiles.
- **Navigation :** Les liens permettent d'accéder aux sections Catalogue, Fonctionnement et Support.

## 4. Retours des participants

- Le contenu mathématique doit rester le sujet principal de chaque écran.
- Les exemples doivent couvrir plusieurs matières de première année au lieu de mélanger des thèmes sans lien avec les études universitaires.
- La progression doit être simple à comprendre et liée aux leçons réelles.
- Les documents PDF, les exercices corrigés et les solutions détaillées doivent être faciles à retrouver.
- Le tuteur doit pouvoir distinguer clairement les ressources publiques et les ressources réservées aux étudiants inscrits.
- Le paiement ne doit pas être présenté comme une fonctionnalité disponible tant qu'il n'a pas été étudié avec les utilisateurs.

## 5. Conformité à la Definition of Done

Les éléments suivants ont été considérés comme terminés :

- la vision du produit est cohérente avec les personas ;
- les epics et les User Stories sont exprimées selon le format établi ;
- les stories prioritaires sont estimées et classées avec MoSCoW ;
- la maquette couvre la navigation principale, la recherche, les filtres et la reprise d'un cours ;
- les thèmes principaux sont adaptés à l'interface claire et à la présentation mobile ;
- les liens internes du projet restent cohérents avec les fichiers livrés ;
- les documents utilisent une structure Markdown lisible et UTF-8.

## 6. Décisions et ajustements

- **Décision :** L'incrément suivant peut commencer, sous réserve de garder les cours de mathématiques au centre du produit.
- **Sprint suivant :** Mettre en place l'accès aux cours, les matières, les leçons, les ressources PDF et la gestion de base côté tuteur.
- **À vérifier :** Valider avec des étudiants la compréhension des niveaux, des prérequis et des catégories de cours.
- **Point d'attention :** Vérifier que la lecture des leçons sur mobile reste fluide avant d'ajouter des fonctionnalités secondaires.
- **Résultat de la revue :** **GO conditionnel** — poursuivre vers Sprint 1 avec les corrections et validations retenues dans cette séance.
