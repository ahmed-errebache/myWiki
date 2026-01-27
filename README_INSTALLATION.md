# WikiCoaster - Guide d'Installation et de Démarrage

## Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP 8.2 ou 8.3+** (vous avez PHP 8.5.1 ✅)
- **Composer** (vous l'avez ✅)
- **Node.js et NPM**
- **Symfony CLI**
- **Docker Desktop** (pour la base de données)

## Étapes d'installation

### 1. Installer les dépendances PHP

```bash
composer install
```

### 2. Installer les dépendances NPM

```bash
npm install
```

### 3. Démarrer Docker (Base de données MySQL)

Assurez-vous que Docker Desktop est lancé, puis :

```bash
docker-compose up -d database
```

La base de données sera accessible sur le port **3307** (pas 3306 pour éviter les conflits).

### 4. Créer la base de données

```bash
symfony console doctrine:database:create
```

### 5. Exécuter les migrations

```bash
symfony console doctrine:migrations:migrate
```

Si vous n'avez pas de migrations, créez le schéma :

```bash
symfony console doctrine:schema:create
```

Ou mettez à jour le schéma si des modifications ont été faites :

```bash
symfony console doctrine:schema:update --force
```

### 6. Charger les données de test (optionnel)

Si des fixtures existent :

```bash
symfony console doctrine:fixtures:load
```

### 7. Compiler les assets (CSS/JS)

Pour le développement :

```bash
npm run watch
```

Ou pour une compilation unique :

```bash
npm run dev
```

### 8. Démarrer le serveur Symfony

```bash
symfony serve
```

Ou si vous n'avez pas Symfony CLI :

```bash
php -S 127.0.0.1:8000 -t public
```

### 9. Accéder à l'application

Ouvrez votre navigateur et allez sur : **http://127.0.0.1:8000**

## Configuration de la base de données

Le fichier `.env` contient la configuration de la base de données :

```env
DATABASE_URL="mysql://root@127.0.0.1:3306/main_tp2?serverVersion=8.0.32&charset=utf8mb4"
```

**Note :** Si Docker utilise le port 3307 (comme configuré dans compose.yaml), vous devrez peut-être modifier l'URL :

```env
DATABASE_URL="mysql://root@127.0.0.1:3307/main_tp2?serverVersion=8.0.32&charset=utf8mb4"
```

Ou créer un fichier `.env.local` pour override :

```bash
# .env.local
DATABASE_URL="mysql://root@127.0.0.1:3307/main_tp2?serverVersion=8.0.32&charset=utf8mb4"
```

## Commandes utiles

### Créer un utilisateur admin (après le démarrage)

1. Créez d'abord un compte via l'interface web
2. Ensuite, connectez-vous à la base de données et modifiez le rôle :

```sql
UPDATE user SET roles = '["ROLE_ADMIN"]' WHERE username = 'votre_username';
```

### Voir les routes disponibles

```bash
symfony console debug:router
```

### Nettoyer le cache

```bash
symfony console cache:clear
```

### Voir les erreurs Doctrine

```bash
symfony console doctrine:schema:validate
```

## Résolution des problèmes

### Port 3306 déjà utilisé

Si le port 3306 est déjà utilisé, le projet utilise déjà le port 3307 dans `compose.yaml`. Vérifiez que votre `.env` utilise le bon port.

### Erreurs de migration

Si vous avez des erreurs de migration, vous pouvez recréer la base de données :

```bash
symfony console doctrine:database:drop --force
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
```

Ou utiliser :

```bash
symfony console doctrine:schema:update --force
```

### Webpack Encore ne se lance pas

Vérifiez que toutes les dépendances NPM sont installées :

```bash
npm install
```

Puis relancez :

```bash
npm run watch
```

### Dossier uploads manquant

Créez le dossier pour les uploads d'images :

```bash
mkdir public\uploads
```

## Structure du projet

```
WikiCoaster/
├── assets/              # Fichiers CSS, JS
├── bin/                 # Commandes console
├── config/              # Configuration Symfony
├── migrations/          # Migrations de base de données
├── public/              # Fichier index.php et assets compilés
│   └── uploads/         # Images uploadées
├── src/
│   ├── Controller/      # Contrôleurs
│   ├── Entity/          # Entités Doctrine
│   ├── Form/            # Formulaires
│   ├── Repository/      # Repositories Doctrine
│   ├── Security/        # Voters, Authenticators
│   └── Service/         # Services (FileUploader, etc.)
├── templates/           # Vues Twig
├── tests/               # Tests
└── var/                 # Cache et logs
```

## Fonctionnalités implémentées

✅ TP1 : Installation de l'environnement  
✅ TP2 : Base de données (Coaster CRUD)  
✅ TP3 : Relations entre entités (Park, Category)  
✅ TP4 : Authentification et autorisation (User, Voter)  
✅ TP5 : Upload de fichiers  
⏳ TP6 : Tests (à compléter)

## Technologies utilisées

- **Symfony 7.x**
- **Doctrine ORM** (base de données)
- **Twig** (moteur de templates)
- **Tailwind CSS + DaisyUI** (design)
- **Webpack Encore** (compilation des assets)
- **Docker** (MySQL)
