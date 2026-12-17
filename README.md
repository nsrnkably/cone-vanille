# Cone-Vanille

Application Web de l'Association des glaciers et des glacières du Canada.
Projet Web 1 (582-32W-MA) — Nisrine Kably et Lara Santana, Susan Barbara.

## Technologies
PHP 8 orienté objet (architecture MVC, sans framework), MySQL avec PDO,
HTML5, CSS3 et JavaScript vanilla.

## Installation
1. Cloner le dépôt :
   `git clone https://github.com/nsrnkably/cone-vanille.git`
2. Dans MySQL (Workbench ou phpMyAdmin), exécuter dans l'ordre :
   `database/reset.sql`, `database/schema.sql`, `database/seed.sql`
3. Copier `config/config.example.php` en `config/config.php`
   et y mettre les accès MySQL.
4. Lancer le serveur à la racine du projet :
   `php -S localhost:8000 -t public`
5. Ouvrir http://localhost:8000

## Comptes de démonstration
Mot de passe pour tous les comptes : `ConeVanille2026!`

| Rôle | Courriel |
|---|---|
| Administrateur | admin@example.com |
| Propriétaire | owner1@example.com |
| Client | camille@example.com |

## Structure
- `app/Controllers` : contrôleurs (et `Api/` pour les API JSON)
- `app/Models` : accès à la base de données
- `app/Views` : vues PHP (gabarit dans `layouts/`, parties communes dans `partials/`)
- `app/Providers` : Database, View, Auth, Validator
- `app/Routes` : routeur et liste des routes
- `config` : configuration (le vrai `config.php` n'est pas dans Git)
- `database` : scripts SQL
- `public` : point d'entrée `index.php` et fichiers CSS, JS et images

## Liens
- GitHub : https://github.com/nsrnkably/cone-vanille
- Site en ligne : https://cone-vanille.e2595739.webdevmaisonneuve.ca/

## Documentation
- [Documentation des API](docs/api.md)