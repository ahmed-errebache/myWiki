# ✅ Checklist de Vérification - WikiCoaster

## État du Projet

Vous êtes actuellement sur la branche: **tp2**

## Prérequis ✓

- [x] PHP 8.5.1 installé
- [x] Composer 2.9.4 installé
- [ ] Node.js et NPM installés (à vérifier)
- [ ] Symfony CLI installé (à vérifier)
- [ ] Docker Desktop installé et démarré

## Fichiers et Structure ✓

### Entités (100%)
- [x] `src/Entity/Coaster.php` - avec tous les champs (name, maxSpeed, length, maxHeight, operating, park, categories, author, published, imageFileName)
- [x] `src/Entity/Park.php` - avec __toString()
- [x] `src/Entity/Category.php` - avec __toString()
- [x] `src/Entity/User.php` - avec authentification

### Contrôleurs (100%)
- [x] `src/Controller/CoasterController.php` - CRUD complet + filtres + pagination
- [x] `src/Controller/ParkController.php` - CRUD
- [x] `src/Controller/CategoryController.php` - CRUD
- [x] `src/Controller/UserController.php` - CRUD
- [x] `src/Controller/SecurityController.php` - Login/Logout
- [x] `src/Controller/RegistrationController.php` - Inscription

### Formulaires (100%)
- [x] `src/Form/CoasterType.php`
- [x] `src/Form/ParkType.php`
- [x] `src/Form/CategoryType.php`
- [x] `src/Form/UserType.php`
- [x] `src/Form/RegistrationFormType.php`

### Repositories (100%)
- [x] `src/Repository/CoasterRepository.php` - avec méthode `findFiltered()` (filtres, pagination, sécurité)
- [x] `src/Repository/ParkRepository.php`
- [x] `src/Repository/CategoryRepository.php`
- [x] `src/Repository/UserRepository.php`

### Sécurité (100%)
- [x] `src/Security/Voter/CoasterVoter.php` - gestion des permissions (EDIT, DELETE)
- [x] Configuration dans `config/packages/security.yaml`

### Services (100%)
- [x] `src/Service/FileUploader/FileUploader.php` - Upload d'images
- [x] `src/Service/FileUploader/FileUploaderInterface.php`
- [x] `src/Service/FileUploader/DummyFileUploader.php`

### Fixtures (100%)
- [x] `src/DataFixtures/UserFixtures.php`
- [x] `src/DataFixtures/ParkFixtures.php`
- [x] `src/DataFixtures/CategoryFixtures.php`
- [x] `src/DataFixtures/CoasterFixtures.php`
- [x] `src/DataFixtures/AppFixtures.php`

### Templates (100%)
- [x] `templates/base.html.twig` - avec menu DaisyUI
- [x] `templates/coaster/` - index, new, edit, delete
- [x] `templates/park/` - CRUD
- [x] `templates/category/` - CRUD
- [x] `templates/user/` - CRUD
- [x] `templates/security/` - login
- [x] `templates/registration/` - register
- [x] `templates/utils/_pagination.html.twig`

### Assets et Design (100%)
- [x] Tailwind CSS configuré
- [x] DaisyUI configuré
- [x] Bootstrap Icons installé
- [x] Webpack Encore configuré

### Migrations (100%)
- [x] 13 fichiers de migration présents

### Uploads (100%)
- [x] Dossier `public/uploads/` créé
- [x] Images de coasters déjà présentes (25+ images)

## Étapes d'Installation

### 1. Installer les dépendances

```bash
# PHP
composer install

# JavaScript
npm install
```

### 2. Configuration de la base de données

Le fichier `.env.local` a été créé avec la bonne configuration :

```env
DATABASE_URL="mysql://root:password@127.0.0.1:3307/main_tp2?serverVersion=8.0.32&charset=utf8mb4"
```

### 3. Démarrer Docker

```bash
docker-compose up -d database
```

Vérifier que le conteneur fonctionne :
```bash
docker ps
```

### 4. Créer et initialiser la base de données

```bash
# Créer la DB
symfony console doctrine:database:create

# Exécuter les migrations
symfony console doctrine:migrations:migrate

# Charger les données de test
symfony console doctrine:fixtures:load
```

### 5. Compiler les assets

```bash
# Pour le développement (surveille les changements)
npm run watch

# Ou pour une compilation unique
npm run dev
```

### 6. Démarrer le serveur

```bash
symfony serve
```

Ou :

```bash
php -S 127.0.0.1:8000 -t public
```

### 7. Accéder à l'application

Ouvrez : http://127.0.0.1:8000

## Utilisateurs de Test

Après avoir chargé les fixtures, vous devriez avoir :

- **Admin** : 
  - Username: `admin`
  - Password: `admin`
  - Rôle: ROLE_ADMIN

- **Utilisateur** :
  - Username: `user`
  - Password: `user`
  - Rôle: ROLE_USER

## Fonctionnalités à Tester

### ✅ Pages Publiques
- [ ] Page d'accueil des coasters (liste avec images)
- [ ] Filtres (par parc, par catégorie, recherche)
- [ ] Pagination
- [ ] Voir uniquement les coasters publiés (si non connecté)

### ✅ Authentification
- [ ] Page d'inscription (`/register`)
- [ ] Page de connexion (`/login`)
- [ ] Déconnexion
- [ ] Voir son username dans le menu une fois connecté

### ✅ Gestion des Coasters (connecté)
- [ ] Créer un coaster
- [ ] Uploader une image
- [ ] Modifier son propre coaster
- [ ] Supprimer son propre coaster (avec confirmation CSRF)
- [ ] Ne pas pouvoir modifier les coasters des autres (sauf admin)

### ✅ Gestion des Parcs
- [ ] Liste des parcs
- [ ] Créer un parc
- [ ] Modifier un parc
- [ ] Supprimer un parc
- [ ] Voir le nombre de coasters par parc

### ✅ Gestion des Catégories
- [ ] Liste des catégories (avec couleur)
- [ ] Créer une catégorie avec sélecteur de couleur
- [ ] Modifier une catégorie
- [ ] Supprimer une catégorie

### ✅ Administration (ROLE_ADMIN uniquement)
- [ ] Accès au menu "Utilisateurs"
- [ ] Liste des utilisateurs
- [ ] Modifier les rôles des utilisateurs
- [ ] Voir tous les coasters (publiés et non publiés)
- [ ] Publier/Dépublier des coasters

### ✅ Sécurité & Voters
- [ ] Un utilisateur ne peut modifier que ses propres coasters
- [ ] Un admin peut tout modifier
- [ ] Protection CSRF sur la suppression
- [ ] Les coasters non publiés sont invisibles (sauf pour l'auteur/admin)

## Vérification des Relations

- [ ] Un Coaster a un Park (ManyToOne)
- [ ] Un Coaster a plusieurs Categories (ManyToMany)
- [ ] Un Coaster a un Author/User (ManyToOne)
- [ ] Un Park a plusieurs Coasters (OneToMany)
- [ ] Une Category a plusieurs Coasters (ManyToMany)
- [ ] Un User a plusieurs Coasters (OneToMany)

## Tests Avancés

### Upload de Fichiers
- [ ] Upload une image JPG ✓
- [ ] Upload une image PNG ✓
- [ ] Tester l'upload d'un fichier PHP (doit être rejeté)
- [ ] Modifier un coaster et changer son image (l'ancienne doit être supprimée)
- [ ] Supprimer un coaster (l'image doit être supprimée)

### Pagination & Filtres
- [ ] Créer plus de 20 coasters et vérifier la pagination
- [ ] Filtrer par parc
- [ ] Filtrer par catégorie
- [ ] Rechercher par nom
- [ ] Combiner plusieurs filtres

## Problèmes Courants et Solutions

### Le port 3306 est déjà utilisé
✅ Résolu : Le projet utilise le port 3307

### Erreur "Vendor directory not found"
```bash
composer install
```

### Erreur "node_modules not found"
```bash
npm install
```

### Erreur "Database does not exist"
```bash
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
```

### Les assets ne se chargent pas
```bash
npm run dev
# ou
npm run watch
```

### Docker ne démarre pas
Vérifiez que Docker Desktop est lancé, puis :
```bash
docker-compose down
docker-compose up -d database
```

### Erreur de migration
```bash
symfony console doctrine:schema:update --force
```

## Commandes Utiles

```bash
# Voir toutes les routes
symfony console debug:router

# Voir la configuration de sécurité
symfony console debug:security

# Nettoyer le cache
symfony console cache:clear

# Voir les erreurs dans les logs
tail -f var/log/dev.log

# Réinitialiser complètement la base de données
symfony console doctrine:database:drop --force
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load
```

## Progression des TPs

- ✅ TP1 : Installation de l'environnement (100%)
- ✅ TP2 : Base de données et CRUD (100%)
- ✅ TP3 : Relations entre entités (100%)
- ✅ TP4 : Authentification et sécurité (100%)
- ✅ TP5 : Upload de fichiers (100%)
- ⏳ TP6 : Tests unitaires et fonctionnels (à compléter)

## Pour TP6 (Tests)

Si vous voulez implémenter le TP6, voici les commandes :

```bash
# Installer les dépendances de test (déjà fait)
composer require --dev symfony/test-pack

# Installer les fixtures (déjà fait)
composer require --dev doctrine/doctrine-fixtures-bundle

# Créer la base de données de test
symfony console doctrine:database:create --env=test

# Créer le schéma de test
symfony console doctrine:schema:create --env=test

# Charger les fixtures de test
symfony console doctrine:fixtures:load --env=test

# Lancer les tests
php bin/phpunit
```

## Scripts Automatiques

Un script `start.bat` a été créé pour automatiser toutes ces étapes :

```bash
.\start.bat
```

Ce script va :
1. Installer les dépendances PHP
2. Installer les dépendances NPM
3. Démarrer Docker
4. Créer la base de données
5. Exécuter les migrations
6. Créer le dossier uploads
7. Compiler les assets en mode watch
8. Afficher les instructions pour démarrer le serveur

---

**Projet complet et prêt à l'emploi! 🎉**
