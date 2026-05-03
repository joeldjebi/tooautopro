# Déploiement FTP TooAutoPro

## 1. Prérequis hébergement

- PHP 8.3 ou supérieur.
- Extension PHP activées: `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`, `curl`.
- Le domaine doit pointer vers le dossier `public`.
- Les dossiers `storage` et `bootstrap/cache` doivent être inscriptibles.

## 2. Préparer le projet en local

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan optimize:clear
```

Si Composer n’est pas disponible sur le serveur, envoyer aussi le dossier `vendor`.
Si Node/NPM n’est pas disponible sur le serveur, envoyer aussi le dossier `public/build`.

## 3. Fichiers à envoyer par FTP

Envoyer tout le projet sauf les éléments listés dans `.ftpignore`.

À envoyer absolument:

- `app`
- `bootstrap`
- `config`
- `database`
- `public`
- `resources/views`
- `routes`
- `storage`, en gardant la structure des dossiers
- `vendor`, si Composer n’est pas disponible sur le serveur
- `artisan`
- `composer.json`
- `composer.lock`

Ne pas envoyer le `.env` local. Créer un `.env` directement sur le serveur.

## 4. Exemple `.env` production

```env
APP_NAME=TooAutoPro
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://votre-domaine.com

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_base
DB_USERNAME=utilisateur_base
DB_PASSWORD=mot_de_passe_base

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

MAIL_MAILER=log
MAIL_FROM_ADDRESS=contact@tooautopro.com
MAIL_FROM_NAME="${APP_NAME}"

WAS_ACCESS_KEY=
WAS_SECRET_KEY=
WASABI_BUCKET=
WASABI_ENDPOINT=
WASABI_REGION=
WASABI_URL=
```

Après avoir créé le `.env`, générer une clé si elle n’existe pas:

```bash
php artisan key:generate --force
```

## 5. Base de données

Sur le serveur:

```bash
php artisan migrate --force
```

Si vous n’avez pas accès SSH, importer manuellement les tables SQL via phpMyAdmin, notamment `quote_requests` pour les demandes de devis.

## 6. Caches production

Une fois le `.env` serveur prêt:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 7. Permissions

Les dossiers suivants doivent être inscriptibles par PHP:

```text
storage/
bootstrap/cache/
```

Sur certains hébergements mutualisés, régler les permissions à `775` ou `755` selon la configuration du serveur.

## 8. Cas où le domaine ne peut pas pointer vers `public`

La meilleure configuration reste de pointer le domaine vers `public`.

Si l’hébergeur impose un dossier comme `public_html`, il faut placer le contenu de `public` dans `public_html`, puis ajuster les chemins dans `public_html/index.php` pour pointer vers le reste du projet placé hors du webroot.
