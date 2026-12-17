# Cône Vanille

Application Web de l'Association des glaciers et des glacières du Canada.
Elle permet de trouver des crèmeries partout au Canada, de consulter leur fiche
et de publier des avis.

Projet Web 1 (582-32W-MA), Collège Maisonneuve — Nisrine Kably et Lara Santana, Susan Barbara.

## Fonctionnalités

**Visiteur**
- Recherche de crèmeries par nom, province, ville et catégories, sans rechargement de la page
- Tri par nom, par note, par date d'ajout ou par proximité (géolocalisation)
- Fiche d'une crèmerie : adresse, description, catégories, photos et avis
- Création d'un compte avec validation du mot de passe en direct

**Client**
- Favoris : ajout et retrait sans rechargement, page « Mes favoris »
- Publication d'un avis (une note de 1 à 5 et un commentaire), avec ou sans JavaScript
- Profil : consultation et modification
- Historique et détail des commandes

**Propriétaire**
- Ajout, modification et suppression de ses crèmeries
- Jusqu'à trois images par crèmerie, par URL ou par fichier (JPG, PNG ou WebP, 2 Mo maximum)
- Coordonnées géographiques calculées automatiquement à partir de l'adresse

**Administrateur**
- Gestion de toutes les crèmeries du site

**Pour tous**
- Mode clair et mode sombre
- Affichage adapté au bureau et au mobile
- Le site fonctionne sans JavaScript (sauf le tri par proximité, l'aperçu des images et le mode sombre)

## Technologies

PHP 8 orienté objet (architecture MVC, sans framework), MySQL avec PDO,
HTML5, CSS3 et JavaScript vanilla (éléments personnalisés et Fetch).

## Prérequis

- PHP 8 avec les modules standards `pdo_mysql`, `fileinfo`, `curl` et `mbstring` (inclus dans PHP, aucune bibliothèque externe)
- MySQL 5.7 et plus (ou MariaDB 10.5.10 et plus), pour la fonction `ST_Distance_Sphere` du tri par proximité

Sans l'extension `curl`, le site fonctionne, mais les coordonnées des nouvelles
crèmeries ne sont pas calculées.

## Installation

1. Cloner le dépôt :
   `git clone https://github.com/nsrnkably/cone-vanille.git`
2. Dans MySQL (Workbench ou phpMyAdmin), exécuter dans l'ordre :
   `database/schema.sql`, puis `database/seed.sql`.
   Pour repartir de zéro plus tard, exécuter d'abord `database/reset.sql`.
3. Copier `config/config.example.php` en `config/config.php`
   et y mettre les accès MySQL.
4. Lancer le serveur à la racine du projet :
   `php -S localhost:8000 -t public`
5. Ouvrir http://localhost:8000

Les images téléversées sont enregistrées dans `public/uploads/shops/`.
Ce dossier est créé automatiquement et n'est pas suivi par Git.

## Comptes de démonstration

Mot de passe pour tous les comptes : `ConeVanille2026!`

| Rôle | Courriel |
|---|---|
| Administrateur | admin@example.com |
| Propriétaire | owner1@example.com |
| Client | camille@example.com |
| Client avec des commandes | thomas@example.com |

## Structure

- `app/Controllers` : contrôleurs (et `Api/` pour les API JSON)
- `app/Models` : accès à la base de données (classe parente `CRUD`)
- `app/Views` : vues PHP (gabarit dans `layouts/`, parties communes dans `partials/`, pages d'erreur dans `errors/`)
- `app/Providers` : Database, View, Auth, Validator, Geocoder
- `app/Routes` : routeur et liste des routes
- `config` : configuration (le vrai `config.php` n'est pas dans Git)
- `database` : scripts SQL
- `docs` : documentation des API et guide utilisateur
- `public` : point d'entrée `index.php` et fichiers CSS, JS et images

## Documentation

- [Documentation des API](docs/api.md)

## Liens

- GitHub : https://github.com/nsrnkably/cone-vanille
- Site en ligne : https://cone-vanille.e2595739.webdevmaisonneuve.ca/