# MyTasks

Application web de gestion de tâches personnelles développée en PHP, sans framework externe. Elle permet de créer, organiser et suivre ses tâches quotidiennes par catégories.

---

## Fonctionnalités

- Inscription et connexion utilisateur
- Création, modification et suppression de tâches
- Organisation des tâches par catégories (avec couleur)
- Catégories par défaut et catégories personnalisées
- Gestion du profil utilisateur
- Pages d'erreur personnalisées (404, 403, SQL, auth)

---

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Backend | PHP (natif, sans framework) |
| Base de données | MySQL 8 |
| Frontend | HTML, CSS (custom), JavaScript (vanilla) |
| Architecture | MVC avec routeur custom |

---

## Architecture

```
mytasks/
├── index.php               # Point d'entrée unique (front controller)
├── config/
│   ├── Database.php        # Classe de connexion PDO
│   └── db.php              # Paramètres de connexion
├── core/
│   ├── Router.php          # Routeur custom
│   └── routes.php          # Déclaration des routes
├── model/
│   ├── User.php
│   ├── Task.php
│   └── Category.php
├── controller/
│   ├── AuthController.php
│   ├── HomeController.php
│   ├── CategoryController.php
│   └── UserController.php
├── view/
│   ├── _header.php
│   ├── home.php
│   ├── login.php / register.php
│   ├── profile.php
│   ├── categories.php
│   ├── newTask.php / editTask.php
│   ├── newCategory.php / editCategory.php
│   ├── error_404.php / error_403.php / error_auth.php / error_sql.php
│   ├── style/              # CSS organisé par page
│   ├── js/                 # JS organisé par page
│   └── assets/             # Favicon et autres ressources
└── mytasks.sql             # Dump de la base de données
```

### Routeur custom

Le routeur analyse l'URL selon le pattern `controller/method/[id]` et instancie dynamiquement le bon contrôleur :

```
/auth/login         → AuthController::login()
/home/new           → HomeController::new()
/home/delete/42     → HomeController::delete($connexion, 42)
```

---

## Base de données

5 tables MySQL :

- `UTILISATEUR` — comptes utilisateurs
- `TACHE` — tâches créées par les utilisateurs
- `CATEGORIE` — catégories disponibles (avec couleur hex)
- `CATEGORIE_DEFAUT` — catégories disponibles pour tous les utilisateurs
- `CATEGORIE_PERSO` — catégories créées par un utilisateur spécifique

---

## Installation

### Prérequis

- PHP >= 8.0
- MySQL >= 8.0
- Un serveur local (XAMPP, WAMP, Laragon, etc.)

### Étapes

1. Cloner le dépôt dans le dossier web de votre serveur local :

```bash
git clone https://github.com/votre-user/mytasks.git
```

2. Importer la base de données :

```bash
mysql -u root -p < mytasks.sql
```

3. Configurer la connexion dans `config/db.php` :

```php
$server   = "localhost";
$database = "mytasks";
$user     = "votre_user";
$password = "votre_password";
```

4. Accéder à l'application via votre navigateur :

```
http://localhost/mytasks/
```

---

## Routes disponibles

| URL | Contrôleur | Action |
|-----|-----------|--------|
| `/auth/login` | AuthController | Connexion |
| `/auth/register` | AuthController | Inscription |
| `/auth/logout` | AuthController | Déconnexion |
| `/home/index` | HomeController | Liste des tâches |
| `/home/new` | HomeController | Créer une tâche |
| `/home/update/{id}` | HomeController | Modifier une tâche |
| `/home/delete/{id}` | HomeController | Supprimer une tâche |
| `/category/index` | CategoryController | Liste des catégories |
| `/category/new` | CategoryController | Créer une catégorie |
| `/category/update/{id}` | CategoryController | Modifier une catégorie |
| `/category/delete/{id}` | CategoryController | Supprimer une catégorie |
| `/user/profile` | UserController | Profil utilisateur |
| `/user/delete` | UserController | Supprimer le compte |
