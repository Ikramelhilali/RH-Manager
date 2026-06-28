# RH Manager - Projet de Synthèse Laravel (FSAC)

Application web interne de gestion des Ressources Humaines permettant à un administrateur authentifié de gérer les départements de l’entreprise ainsi que les employés qui leur sont rattachés.

---

## 🚀 Fonctionnalités implémentées

*   **Authentification complète & Sécurité :** Accès restreint via Middleware (généré avec Laravel Breeze). Redirection automatique des visiteurs non connectés.
*   **CRUD Départements (ORM Eloquent) :** Ajout, modification, listing et suppression des départements.
*   **CRUD Employés (ORM Eloquent) :** Gestion du personnel avec affichage dynamique du département lié (via relation de table).
*   **Upload de fichier :** Téléversement de la photo de l'employé avec contrôle de l'extension (`jpeg, png, jpg`) et restriction de la taille (Max 2 Mo).
*   **Validation côté serveur :** Formulaires sécurisés avec messages d'erreur personnalisés intégralement rédigés en **français**.
*   **Ergonomie :** Liens d'accès rapides et boutons de déconnexion sur le Tableau de bord.

---

## 🛠️ Guide d'installation (Pour intégrer/lancer l'application ailleurs)

Si vous récupérez ce projet sur une autre machine, suivez ces étapes pour le faire fonctionner :

### 1. Cloner le projet ou extraire l'archive
Placez-vous dans le dossier du projet via votre terminal.

### 2. Installer les dépendances PHP (Vendor)
Le dossier `vendor/` n'étant pas inclus, réinstallez-le avec :
bash
composer install

### 3. Configurer l'environnement (.env)
Copiez le fichier d'exemple pour créer votre propre fichier de configuration :

Bash
cp .env.example .env
Ouvrez le fichier .env fraîchement créé et configurez vos accès à la base de données MySQL :

Code snippet
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=root
DB_PASSWORD=

### 4. Générer la clé de l'application
Bash
php artisan key:generate

### 5. Exécuter les migrations (Création des tables)
Cette commande va créer automatiquement la structure de la base de données (Users, Departments, Employees) ainsi que les contraintes de clés étrangères :

Bash
php artisan migrate

### 6. Créer le lien symbolique pour les photos (Upload)
Pour que les photos des employés téléchargées soient visibles sur le navigateur, activez le lien vers le dossier public :

Bash
php artisan storage:link

### 7. Lancer l'application
Démarrez le serveur local de Laravel :

Bash
php artisan serve
L'application sera accessible à l'adresse : http://127.0.0.1:8000

(Note : Pour le design de cette version rapide, Tailwind CSS est directement injecté via CDN dans les layouts principaux, évitant ainsi la compilation obligatoire via NPM).

📋 Liste des commandes principales utilisées durant le développement
Pour mémoire, voici les commandes clés ayant servi à bâtir l'application :

Bash
# Création du projet
composer create-project laravel/laravel rh-manager

# Génération des Modèles et des fichiers de Migration (-m)
php artisan make:model Department -m
php artisan make:model Employee -m

# Installation du système d'authentification rapide
composer require laravel/breeze --dev
php artisan breeze:install blade

# Génération des contrôleurs de ressources (CRUD)
php artisan make:controller DepartmentController --resource
php artisan make:controller EmployeeController --resource