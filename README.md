E-Commerce - mini_mvc

Application e-commerce développée en PHP  avec PostgreSQL.
Architecture basée sur le pattern MVC (Model-View-Controller).

Prérequis
Avant de commencer, assurez-vous d'avoir installé :

PHP >= 8.0 (XAMPP recommandé)
PostgreSQL >= 12 (Télécharger)
Composer (Télécharger)
Git (Télécharger)


Installation
1. Cloner le projet
bash
git clone <url-du-projet>
cd mini_mvc
2. Installer les dépendances
bash
composer install
composer dump-autoload

Configuration de la base de données
Étape 1 : Démarrer PostgreSQL
Via XAMPP Control Panel :

Ouvrez XAMPP Control Panel
Cliquez sur "Start" à côté de Apache et Mysql


Étape 2 : Créer la base de données
Méthode 1 : Via pgAdmin

Ouvrez pgAdmin 4
Connectez-vous avec votre mot de passe PostgreSQL
Clic droit sur "Databases" → "Create" → "Database"
Nom : ecommerce
Cliquez sur "Save"

Méthode 2 : Via ligne de commande
bash
# Se connecter à PostgreSQL
psql -U postgres

# Créer la base de données
CREATE DATABASE ecommerce;

# Se connecter à la base
\c ecommerce

# Quitter psql
\q

Étape 3 : Importer la structure et les données
Via pgAdmin :

Clic droit sur la base ecommerce → "Query Tool"
Copiez-collez le contenu du fichier database.sql
Cliquez sur Execute


Étape 4 : Vérifier l'installation
sql
-- Se connecter à la base
psql -U postgres -d ecommerce

-- Lister les tables
\dt

-- Quitter
\q

Étape 5 : Configuration du backend
Modifier le fichier config.ini :
iniDB_HOST=localhost
DB_NAME=ecommerce
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe


Lancement du projet
Serveur PHP intégré
bash
# Aller dans le dossier public
cd public

# Lancer le serveur PHP
php -S localhost:8000

# Le site est maintenant accessible sur http://localhost:8000
Logs attendus :
[Fri Dec 20 10:00:00 2025] PHP 8.2.12 Development Server (http://localhost:8000) started

Structure du projet
mini_mvc/
│
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── HomeController.php
│   │   ├── OrderController.php
│   │   ├── ProductController.php
│   │   └── UserController.php
│   │
│   ├── Core/
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   └── Router.php
│   │
│   ├── Models/
│   │   ├── Cart.php
│   │   ├── Category.php
│   │   ├── Client.php
│   │   ├── Order.php
│   │   └── Product.php
│   │
│   └── Views/
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── cart/
│       │   └── index.php
│       ├── home/
│       │   └── index.php
│       ├── orders/
│       │   ├── checkout.php
│       │   ├── confirmation.php
│       │   ├── detail.php
│       │   └── history.php
│       ├── products/
│       │   ├── detail.php
│       │   └── index.php
│       ├── user/
│       │   ├── account.php
│       │   └── list.php
│       └── layout.php
│
├── public/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   │   ├── ballon.jpg
│   │   ├── basket.jpg
│   │   ├── bd.jpg
│   │   ├── cafetiere.jpg
│   │   ├── coussin.jpg
│   │   ├── ecouteur.jpg
│   │   ├── halteres.jpg
│   │   └── jean.jpg
│   ├── vendor/
│   ├── .htaccess
│   └── index.php
│
├── vendor/
│
├── .gitignore
├── composer.json
├── composer.lock
├── config.ini
├── database.sql
└── README.md

Base de données
Tables principales

users : Utilisateurs du site
categories : Catégories de produits
products : Produits disponibles
orders : Commandes passées
order_items : Détails des commandes

Relations

Un produit appartient à une catégorie
Une commande est associée à un utilisateur
Une commande contient plusieurs articles (order_items)


Fonctionnalités
Catalogue

Affichage des produits par catégorie
Recherche et filtrage de produits
Images des produits

Panier

Ajout, suppression et modification des produits
Calcul du total en temps réel
Persistance du panier en session

Authentification

Inscription et connexion
Déconnexion
Protection des routes privées

Commandes

Validation des commandes
Historique des commandes
Détails des commandes
Statuts de commande


Dépannage
Problème : PostgreSQL ne démarre pas
bash
# Windows
net stop postgresql-x64-16
net start postgresql-x64-16

# Linux/Mac
sudo service postgresql restart

Problème : Erreur "Class not found"
bash
composer dump-autoload

Problème : Port 8000 déjà utilisé
bash
# Trouver le processus
netstat -ano | findstr :8000

# Tuer le processus (remplacer <PID>)
taskkill /PID <PID> /F

Problème : Images ne s'affichent pas
Vérifier :

Les fichiers sont dans public/images/
Les URLs dans la base de données sont correctes
Tester l'accès direct : http://localhost:8000/images/ballon.jpg

Auteur :(https://github.com/mariinaay)