# Help Queue

Application Laravel pour gérer une file d'attente de demandes d'aide.

## Prérequis

PHP 8.4.1 ou plus, Composer, Node.js 22.12 ou plus et npm.

## Installation

```bash
git clone https://github.com/mskstudant-ai/help-queue.git help-queue
cd help-queue
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

La commande `migrate` propose de créer le fichier de base de données : répondez oui.

Ouvrez ensuite http://localhost:8000.
