# 🎢 WikiCoaster - Guide de Démarrage Rapide

## ✅ Statut du Projet

Votre projet **WikiCoaster** est **COMPLET et PRÊT** à être utilisé!

Vous êtes sur la branche : **tp2**

Tous les TPs (1 à 5) sont implémentés :
- ✅ TP1 : Environnement installé
- ✅ TP2 : Base de données + CRUD Coaster
- ✅ TP3 : Relations (Park, Category)
- ✅ TP4 : Authentification & Sécurité
- ✅ TP5 : Upload de fichiers
- ⏳ TP6 : Tests (structure présente, tests à écrire)

## 🚀 Démarrage Rapide (3 méthodes)

### Méthode 1 : Script PowerShell (Recommandé)

```powershell
.\start.ps1
```

Puis dans un autre terminal :
```bash
symfony serve
```

### Méthode 2 : Script Batch

```cmd
start.bat
```

Puis dans un autre terminal :
```bash
symfony serve
```

### Méthode 3 : Manuel

```bash
# 1. Installer les dépendances
composer install
cmd /c "npm install"

# 2. Démarrer Docker
docker-compose up -d database

# 3. Créer et initialiser la DB
symfony console doctrine:database:create --if-not-exists
symfony console doctrine:migrations:migrate --no-interaction

# 4. (Optionnel) Charger les données de test
symfony console doctrine:fixtures:load

# 5. Compiler les assets (dans un terminal séparé)
cmd /c "npm run watch"

# 6. Démarrer le serveur (dans un autre terminal)
symfony serve
```

## 🌐 Accès

Une fois le serveur démarré :
- **URL** : http://127.0.0.1:8000
- **Port DB** : 3307 (Docker MySQL)

## 👤 Comptes de Test

Après avoir chargé les fixtures :

| Username | Password | Rôle |
|----------|----------|------|
| `admin` | `admin` | ROLE_ADMIN |
| `user` | `user` | ROLE_USER |

## 📁 Structure du Projet

```
WikiCoaster/
├── assets/                  # CSS, JS, images source
│   └── styles/app.css       # Tailwind + DaisyUI
├── config/                  # Configuration Symfony
├── migrations/              # 13 fichiers de migration
├── public/
│   └── uploads/             # ✅ Images uploadées (25+ déjà présentes)
├── src/
│   ├── Controller/          # ✅ 7 contrôleurs
│   ├── Entity/              # ✅ 4 entités (Coaster, Park, Category, User)
│   ├── Form/                # ✅ 5 formulaires
│   ├── Repository/          # ✅ 4 repositories
│   ├── Security/            # ✅ CoasterVoter
│   ├── Service/             # ✅ FileUploader
│   └── DataFixtures/        # ✅ 5 fixtures
├── templates/               # ✅ Vues Twig complètes
├── .env                     # Configuration base
├── .env.local               # ✅ Configuration locale (port 3307)
├── compose.yaml             # ✅ Docker MySQL
├── start.bat                # ✅ Script Windows
├── start.ps1                # ✅ Script PowerShell
├── CHECKLIST.md             # ✅ Liste de vérification complète
└── README_INSTALLATION.md   # ✅ Guide détaillé
```

## 🔧 Fonctionnalités Implémentées

### 📋 CRUD Complet
- ✅ Coasters (avec filtres, pagination, recherche)
- ✅ Parcs d'attractions
- ✅ Catégories (avec sélecteur de couleur)
- ✅ Utilisateurs (admin uniquement)

### 🔐 Sécurité
- ✅ Inscription / Connexion
- ✅ Rôles (USER, ADMIN)
- ✅ Voter pour les permissions
- ✅ Protection CSRF
- ✅ Coasters publiés/non publiés

### 📸 Upload d'Images
- ✅ Upload sécurisé
- ✅ Validation de type (images uniquement)
- ✅ Suppression automatique des anciennes images
- ✅ Affichage dans les listes

### 🎨 Design
- ✅ Tailwind CSS
- ✅ DaisyUI (composants UI)
- ✅ Bootstrap Icons
- ✅ Responsive
- ✅ Menu de navigation

### 🔗 Relations
- ✅ Coaster → Park (ManyToOne)
- ✅ Coaster ↔ Category (ManyToMany)
- ✅ Coaster → User/Author (ManyToOne)

## ⚠️ Points d'Attention

### Problème NPM PowerShell

Si vous avez l'erreur "l'exécution de scripts est désactivée" :

**Solution 1** : Utiliser cmd
```bash
cmd /c "npm install"
cmd /c "npm run watch"
```

**Solution 2** : Autoriser les scripts (Admin)
```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

### Port MySQL

Le projet utilise le port **3307** (pas 3306) pour éviter les conflits.
Configuration dans `.env.local` :
```env
DATABASE_URL="mysql://root:password@127.0.0.1:3307/main_tp2?serverVersion=8.0.32&charset=utf8mb4"
```

### Docker

Assurez-vous que **Docker Desktop** est lancé avant d'exécuter :
```bash
docker-compose up -d database
```

Vérifier que le conteneur fonctionne :
```bash
docker ps
```

## 🧪 Commandes Utiles

### Base de données

```bash
# Réinitialiser complètement la DB
symfony console doctrine:database:drop --force
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load

# Voir le schéma
symfony console doctrine:schema:validate

# Mettre à jour le schéma (alternative aux migrations)
symfony console doctrine:schema:update --force
```

### Assets

```bash
# Mode watch (recommandé pour le développement)
cmd /c "npm run watch"

# Compilation unique
cmd /c "npm run dev"

# Production
cmd /c "npm run build"
```

### Debug

```bash
# Voir toutes les routes
symfony console debug:router

# Voir la configuration de sécurité
symfony console debug:security

# Nettoyer le cache
symfony console cache:clear

# Voir les logs
tail -f var/log/dev.log
```

### Docker

```bash
# Arrêter
docker-compose down

# Redémarrer
docker-compose restart database

# Voir les logs
docker-compose logs database
```

## 📝 Choses à Vérifier

### 1. Créer un compte

- ✅ Aller sur `/register`
- ✅ Remplir le formulaire (username, email, password)
- ✅ Vérifier que vous êtes connecté

### 2. Créer un coaster

- ✅ Cliquer sur "Coasters" dans le menu
- ✅ Cliquer sur "Nouveau coaster"
- ✅ Remplir le formulaire
- ✅ Sélectionner un parc
- ✅ Sélectionner des catégories
- ✅ Uploader une image
- ✅ Sauvegarder

### 3. Tester les filtres

- ✅ Filtrer par parc
- ✅ Filtrer par catégorie
- ✅ Rechercher par nom
- ✅ Naviguer dans la pagination

### 4. Tester la sécurité

- ✅ Essayer de modifier un coaster d'un autre utilisateur (doit être refusé)
- ✅ Se connecter en admin et modifier n'importe quel coaster (doit fonctionner)
- ✅ Publier/Dépublier un coaster (admin uniquement)

## 📚 Documentation Complète

Pour plus de détails, consultez :
- **CHECKLIST.md** : Liste complète des fonctionnalités à tester
- **README_INSTALLATION.md** : Guide d'installation détaillé

## 🆘 Besoin d'Aide ?

### Erreur "vendor directory not found"
```bash
composer install
```

### Erreur "node_modules not found"
```bash
cmd /c "npm install"
```

### Erreur "Database does not exist"
```bash
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
```

### Les assets ne se chargent pas
```bash
cmd /c "npm run dev"
```

### Docker ne démarre pas
1. Vérifier que Docker Desktop est lancé
2. `docker-compose down`
3. `docker-compose up -d database`

### Réinitialiser complètement
```bash
# 1. Supprimer la DB
symfony console doctrine:database:drop --force

# 2. Tout recréer
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load

# 3. Recompiler les assets
cmd /c "npm run dev"
```

## ✨ Prochaines Étapes

### Pour compléter le TP6 (Tests)

1. Créer des tests unitaires et fonctionnels
2. Configurer l'environnement de test
3. Exécuter les tests avec PHPUnit

```bash
# Créer la DB de test
symfony console doctrine:database:create --env=test
symfony console doctrine:schema:create --env=test
symfony console doctrine:fixtures:load --env=test

# Lancer les tests
php bin/phpunit
```

### Améliorations possibles

- [ ] Ajouter plus de filtres
- [ ] Pagination AJAX
- [ ] API REST
- [ ] Système de notation
- [ ] Commentaires sur les coasters
- [ ] Favoris utilisateur
- [ ] Export PDF/Excel

---

**🎉 Bon développement avec Symfony !**
