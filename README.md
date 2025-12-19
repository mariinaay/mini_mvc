# E-Commerce - mini_mvc

Application e-commerce développée en **PHP** avec **PostgreSQL**.  
Architecture basée sur le pattern **MVC (Model-View-Controller)**.

---

## Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP** >= 8.0 ([XAMPP](https://www.apachefriends.org/) recommandé)
- **PostgreSQL** >= 12 ([Télécharger](https://www.postgresql.org/download/))
- **Composer** ([Télécharger](https://getcomposer.org/))
- **Git** ([Télécharger](https://git-scm.com/))

---

## Installation

### 1. Cloner le projet

```bash
git clone (url_projet)
cd mini_mvc
```

### 2. Installer les dépendances

```bash
composer install
composer dump-autoload
```

---

## Configuration de la base de données

### Étape 1 : Démarrer PostgreSQL

#### **Via XAMPP Control Panel :**

1. Ouvrez **XAMPP Control Panel**
2. Cliquez sur **"Start"** à côté de **Mysql** et **Apache**



---

### Étape 2 : Créer la base de données

#### **Méthode 1 : Via pgAdmin**

1. Ouvrez **pgAdmin 4**
2. Connectez-vous avec votre mot de passe PostgreSQL
3. Clic droit sur **"Databases"** → **"Create"** → **"Database"**
4. Nom : `ecommerce`
5. Cliquez sur **"Save"**

#### **Méthode 2 : Via ligne de commande**

```bash
# Se connecter à PostgreSQL
psql -U postgres

# Créer la base de données
CREATE DATABASE ecommerce;

# Se connecter à la base
\c ecommerce

# Quitter psql
\q
```

---

### Étape 3 : Importer la structure et les données

#### **Via pgAdmin :**

1. Clic droit sur la base **ecommerce** → **"Query Tool"**
2. Copiez-collez le contenu du fichier `database.sql`
3. Cliquez sur **Execute**

#### **Via ligne de commande :**

```bash
# Depuis la racine du projet
psql -U postgres -d ecommerce -f database.sql
```

---

### Étape 4 : Vérifier l'installation

```sql
-- Se connecter à la base
psql -U postgres -d ecommerce

-- Lister les tables
\dt


-- Quitter
\q
```

---

### Étape 5 : Configuration du backend

Modifier le fichier **`config.ini`** :

```ini
DB_HOST=localhost
DB_NAME=ecommerce
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe
```

---

## Lancement du projet

### Serveur PHP intégré

```bash
# Aller dans le dossier public
cd public

# Lancer le serveur PHP
php -S localhost:8000

# Le site est maintenant accessible sur http://localhost:8000
```

**Logs attendus :**

```
[Fri Dec 20 10:00:00 2025] PHP 8.2.12 Development Server (http://localhost:8000) started
```

---

### Apache/Nginx (optionnel)

Configurer le **DocumentRoot** vers le dossier `public/`

---

## Accéder à l'application

Ouvrez votre navigateur et allez sur :

**http://localhost:8000**


---

## Structure du projet

```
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
```

---

## Base de données

### Tables principales

- **users** : Utilisateurs du site
- **categories** : Catégories de produits
- **products** : Produits disponibles
- **orders** : Commandes passées
- **order_items** : Détails des commandes

### Relations

- Un produit appartient à une catégorie
- Une commande est associée à un utilisateur
- Une commande contient plusieurs articles (order_items)

---

## Fonctionnalités

### Catalogue

- Affichage des produits par catégorie
- Recherche et filtrage de produits
- Images des produits

### Panier

- Ajout, suppression et modification des produits
- Calcul du total en temps réel
- Persistance du panier en session

### Authentification

- Inscription et connexion
- Déconnexion
- Protection des routes privées

### Commandes

- Validation des commandes
- Historique des commandes
- Détails des commandes
- Statuts de commande

---

## Dépannage

### Problème : PostgreSQL ne démarre pas

```bash
# Windows
net stop postgresql-x64-16
net start postgresql-x64-16

# Linux/Mac
sudo service postgresql restart
```

---

### Problème : Erreur "Class not found"

```bash
composer dump-autoload
```

---

### Problème : Port 8000 déjà utilisé

```bash
# Trouver le processus
netstat -ano | findstr :8000

# Tuer le processus (remplacer <PID>)
taskkill /PID <PID> /F
```

---

### Problème : Images ne s'affichent pas

**Vérifier :**

1. Les fichiers sont dans `public/images/`
2. Les URLs dans la base de données sont correctes
3. Tester l'accès direct : `http://localhost:8000/images/ballon.jpg`

---

## Scripts utiles

### Tester le backend

```bash
cd public
php -S localhost:8000
```

### Tester une route

```bash
curl http://localhost:8000/products
```

### Gérer la base de données

```bash
# Exporter la base
pg_dump -U postgres ecommerce > backup.sql

# Importer la base
psql -U postgres -d ecommerce < backup.sql
```

---
