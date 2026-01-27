# 🎢 WikiCoaster

Une application web Symfony pour gérer et découvrir les montagnes russes (roller coasters) du monde entier.

![Symfony](https://img.shields.io/badge/Symfony-7.x-000000?style=flat&logo=symfony)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=flat&logo=php)
![TailwindCSS](https://img.shields.io/badge/Tailwind-4.x-06B6D4?style=flat&logo=tailwindcss)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)
![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?style=flat&logo=docker)

---

## 🚀 Démarrage Rapide

### Option 1 : Script Automatique (Recommandé)

```powershell
.\start.ps1
```

Puis dans un autre terminal :
```bash
symfony serve
```

### Option 2 : Manuel

```bash
# 1. Installer les dépendances
composer install
cmd /c "npm install"

# 2. Démarrer Docker et créer la DB
docker-compose up -d database
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate

# 3. (Optionnel) Charger les données de test
symfony console doctrine:fixtures:load

# 4. Compiler les assets (terminal 1)
cmd /c "npm run watch"

# 5. Démarrer le serveur (terminal 2)
symfony serve
```

**🌐 Accès** : http://127.0.0.1:8000

---

## 📚 Documentation

- **[DEMARRAGE_RAPIDE.md](DEMARRAGE_RAPIDE.md)** ⭐ - Guide express pour démarrer en 5 minutes
- **[README_INSTALLATION.md](README_INSTALLATION.md)** - Guide d'installation détaillé
- **[CHECKLIST.md](CHECKLIST.md)** - Liste de vérification complète
- **[RAPPORT_VERIFICATION.md](RAPPORT_VERIFICATION.md)** - État du projet et vérifications

---

## ✨ Fonctionnalités

### 🎯 Gestion Complète
- **Coasters** : Créer, modifier, supprimer des fiches de montagnes russes
- **Parcs** : Gérer les parcs d'attractions
- **Catégories** : Classifier les coasters (aquatique, bois, intérieur, etc.)
- **Utilisateurs** : Système d'inscription et de connexion

### 🔐 Sécurité
- Authentification complète
- Rôles utilisateurs (USER, ADMIN)
- Permissions granulaires (Voters)
- Protection CSRF
- Gestion de la publication des coasters

### 📸 Upload d'Images
- Upload sécurisé d'images
- Validation de type
- Suppression automatique des anciennes images
- Affichage dans les listes

### 🎨 Interface Moderne
- Design responsive avec Tailwind CSS
- Composants DaisyUI
- Bootstrap Icons
- Menu de navigation intuitif
- Filtres et recherche
- Pagination

---

## 👤 Comptes de Test

Après avoir chargé les fixtures :

| Username | Password | Rôle |
|----------|----------|------|
| `admin` | `admin` | Administrateur |
| `user` | `user` | Utilisateur |

---

## 🛠️ Technologies

### Backend
- **Symfony 7.x** - Framework PHP
- **Doctrine ORM** - Base de données
- **Twig** - Moteur de templates
- **Symfony Security** - Authentification

### Frontend
- **Tailwind CSS 4.x** - Framework CSS
- **DaisyUI** - Composants UI
- **Bootstrap Icons** - Icônes
- **Webpack Encore** - Bundler

### Base de Données
- **MySQL 8.0** - Via Docker
- **Port** : 3307

---

## 📁 Structure

```
WikiCoaster/
├── assets/              # CSS, JS
├── config/              # Configuration Symfony
├── migrations/          # Migrations de base de données
├── public/              
│   └── uploads/         # Images uploadées
├── src/
│   ├── Controller/      # Contrôleurs
│   ├── Entity/          # Entités (Coaster, Park, Category, User)
│   ├── Form/            # Formulaires
│   ├── Repository/      # Requêtes personnalisées
│   ├── Security/        # Voters, Authenticators
│   ├── Service/         # Services (FileUploader)
│   └── DataFixtures/    # Données de test
└── templates/           # Vues Twig
```

---

## 🎓 TPs Implémentés

- ✅ **TP1** : Installation de l'environnement
- ✅ **TP2** : Base de données et CRUD
- ✅ **TP3** : Relations entre entités
- ✅ **TP4** : Authentification et sécurité
- ✅ **TP5** : Upload de fichiers
- ⏳ **TP6** : Tests unitaires et fonctionnels (structure présente)

---

## 🧪 Commandes Utiles

### Base de Données
```bash
# Créer la DB
symfony console doctrine:database:create

# Migrations
symfony console doctrine:migrations:migrate

# Charger les fixtures
symfony console doctrine:fixtures:load

# Réinitialiser
symfony console doctrine:database:drop --force
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load
```

### Assets
```bash
# Mode watch (développement)
cmd /c "npm run watch"

# Compilation unique
cmd /c "npm run dev"

# Production
cmd /c "npm run build"
```

### Debug
```bash
# Routes
symfony console debug:router

# Sécurité
symfony console debug:security

# Cache
symfony console cache:clear
```

---

## ⚠️ Problèmes Courants

### NPM ne fonctionne pas dans PowerShell

**Solution** : Utiliser cmd
```bash
cmd /c "npm install"
cmd /c "npm run watch"
```

### Erreur de base de données

**Solution** : Vérifier le port (3307) dans `.env.local`
```env
DATABASE_URL="mysql://root:password@127.0.0.1:3307/main_tp2?serverVersion=8.0.32&charset=utf8mb4"
```

### Docker ne démarre pas

**Solution** :
1. Vérifier que Docker Desktop est lancé
2. `docker-compose down`
3. `docker-compose up -d database`

---

## 📖 En Savoir Plus

- [Documentation Symfony](https://symfony.com/doc/current/index.html)
- [Doctrine ORM](https://www.doctrine-project.org/)
- [Tailwind CSS](https://tailwindcss.com/)
- [DaisyUI](https://daisyui.com/)

---

## 📝 Licence

Ce projet est un projet éducatif réalisé dans le cadre des TPs de développement web.

---

## 🤝 Contribution

1. Créer une branche pour votre fonctionnalité
2. Faire vos modifications
3. Créer une pull request

---

**Développé avec ❤️ et Symfony**
