# Boutik — gestion de stock et de ventes (Laravel + MySQL + Tailwind)

Ce dossier contient les fichiers de l'application à poser sur un Laravel 11 ou 12 neuf.

## Installation
```bash
composer create-project laravel/laravel boutik && cd boutik
composer require laravel/breeze --dev && php artisan breeze:install blade   # connexion
composer require barryvdh/laravel-dompdf                                    # export PDF
npm install && npm run build
```
1. Copiez le contenu de ce dossier dans le projet `boutik` (acceptez d'écraser `routes/web.php`, `app/Models/User.php` et `DatabaseSeeder.php`).
2. Créez la base MySQL `boutik` et renseignez `.env` : `DB_CONNECTION=mysql`, `DB_DATABASE=boutik`, `DB_USERNAME`, `DB_PASSWORD`.
3. `php artisan migrate --seed` puis `php artisan serve`.

Comptes créés par le seeder (changez les mots de passe) :
- admin@boutik.test / password (administrateur)
- employe@boutik.test / password (employé)

## Rôles
- **Administrateur** : tout (produits, prix d'achat, bénéfices, utilisateurs, annulation de commande).
- **Employé** : caisse, clients, consultation des produits (sans prix d'achat), ses propres commandes.

## Exports
- PDF d'une facture : bouton « PDF » (dompdf). Excel : « Exporter (Excel) » génère un CSV lisible par Excel.

## À faire avant la production
Désactiver l'inscription publique de Breeze (retirer les routes `register` dans `routes/auth.php`) et remplacer le CDN Tailwind par la compilation Vite.
