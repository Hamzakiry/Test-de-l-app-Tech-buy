TechBuy – Mini Projet Qualité Logicielle (Partie 2)
1. Introduction

Ce projet s’inscrit dans le cadre du module Qualité Logicielle.
Il consiste à améliorer significativement la qualité du projet TechBuy, une application web e-commerce développée en PHP (backend) et Angular (frontend), suite à un audit qualité réalisé en Partie 1.

L’objectif principal est de mettre en place une stratégie complète de tests et d’améliorer les indicateurs SonarQube afin de rendre le projet plus fiable, maintenable et prêt pour la production académique.

2. Contexte du Projet

TechBuy est une application permettant aux utilisateurs de :

Parcourir un catalogue de produits technologiques

Ajouter des articles à un panier

Passer des commandes

Consulter l’historique des achats

Technologies utilisées

Backend

PHP orienté objet

Architecture MVC légère

PHPUnit

Xdebug

MySQL

Frontend

Angular (TypeScript, HTML, SCSS)

Jest / Angular TestBed

Infrastructure

Docker

docker-compose

SonarQube

3. Problèmes identifiés lors de l’audit (Partie 1)

Couverture de test : 0 %

11 bugs de fiabilité

8 Security Hotspots

Code dupliqué

Quality Gate SonarQube non validée

Ces résultats ont mis en évidence l’absence de stratégie de test et des faiblesses importantes en termes de qualité logicielle.

4. Objectifs du Mini-Projet

Mettre en place des tests unitaires sur les modules critiques

Implémenter des tests d’intégration

Automatiser des tests fonctionnels (End-to-End)

Atteindre une couverture de code supérieure ou égale à 70 %

Valider la Quality Gate SonarQube

5. Stratégie de Test

La stratégie adoptée respecte la pyramide des tests :

Tests unitaires (base)

Tests d’intégration

Tests fonctionnels (E2E)

Cette approche permet d’assurer un bon équilibre entre rapidité d’exécution, précision et couverture fonctionnelle.

6. Tests Unitaires
Backend (PHP – PHPUnit)

Les tests unitaires ont été implémentés pour les modules suivants :

Gestion du panier

Calcul des prix

Validation des commandes

Bonnes pratiques appliquées :

Méthode AAA (Arrange – Act – Assert)

Tests des cas nominaux

Tests des cas limites (panier vide, stock insuffisant)

Tests des cas d’erreur (paiement refusé)

Utilisation du mocking pour isoler les dépendances (base de données, services externes)

Objectif : couverture minimale de 60 % sur la logique métier critique.

Frontend (Angular – Jest)

Tests réalisés sur :

ProductService

AuthService

Gestion du panier côté client

Outils utilisés :

Jest

Angular TestBed

HttpClientTestingModule

Mocks pour les appels HTTP

7. Tests d’Intégration
Backend

Validation de l’intégration entre :

Controller → Service → Repository → Base de données

Utilisation d’une base de données de test

Vérification des transactions

Validation des contraintes métier

Gestion des erreurs

Frontend

Tests d’intégration entre composants et services

Simulation des appels HTTP

Vérification du comportement réel de l’application

8. Tests Fonctionnels (End-to-End)

Outil utilisé : Cypress

Scénarios automatisés :

Utilisateur non connecté → navigation catalogue → ajout panier → connexion → validation commande

Utilisateur connecté → consultation historique commandes

Gestion des erreurs (paiement refusé, stock insuffisant)

Les tests sont exécutés sur une instance locale démarrée via Docker.

9. Couverture et Analyse Qualité
Outils utilisés

PHPUnit + Xdebug

Jest Coverage

SonarQube

Résultats obtenus

Couverture globale ≥ 70 %

Réduction des bugs critiques

Correction des Security Hotspots

Validation de la Quality Gate

10. Lancement du Projet

Démarrer l’environnement :

docker-compose up -d

Tests backend :

vendor/bin/phpunit --coverage-html coverage

Tests frontend :

npm test -- --coverage

Tests E2E :

npx cypress open
11. Structure des Dossiers
backend/
  └── tests/

frontend/
  └── src/app/__tests__/

cypress/
  └── e2e/
12. Conclusion

La mise en place d’une stratégie de test complète a permis :

D’améliorer significativement la fiabilité du projet

De réduire les risques de régression

D’augmenter la maintenabilité du code

De valider les standards de qualité via SonarQube

Le projet TechBuy est désormais structuré, testé et conforme aux exigences académiques en matière de qualité logicielle.
