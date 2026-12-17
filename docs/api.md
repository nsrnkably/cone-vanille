# Documentation des API

Les API de Cône Vanille permettent d'effectuer certaines opérations
sans rechargement complet de la page grâce à JavaScript et à Fetch.

Les routes `/api/` retournent des réponses au format JSON.
Les routes hybrides peuvent également retourner du JSON lorsque
le paramètre `format=json` est envoyé.

## 1. Validation du mot de passe

**Route :** `POST /api/account/password/validate`

Vérifie si un mot de passe respecte les critères de validation utilisés
lors de l'inscription.

### Corps de la requête

```json
{
  "password": "Exemple123"
}
```

### Réponse HTTP 200

```json
{
  "valid": true,
  "checks": {
    "length": {
      "label": "Au moins 8 caractères",
      "ok": true
    },
    "uppercase": {
      "label": "Une lettre majuscule",
      "ok": true
    },
    "digit": {
      "label": "Un chiffre",
      "ok": true
    }
  }
}
```

La propriété `valid` vaut `false` lorsque le mot de passe ne respecte
pas tous les critères.

### Réponse HTTP 400

Retournée lorsque le champ `password` est absent ou n'est pas une chaîne
de caractères.

```json
{
  "errors": {
    "password": "Le champ « password » est requis."
  }
}
```

## 2. Filtrage des villes par province

**Route :** `POST /api/cities`

Retourne les identifiants des villes associées à la province sélectionnée.

### Corps de la requête

```json
{
  "province_id": 1
}
```

### Réponse HTTP 200

Exemple de réponse (liste abrégée) :

```json
{
  "city_ids": [5, 7, 360]
}
```

Un tableau vide est retourné si aucune ville ne correspond à la province.

### Réponse HTTP 400

Retournée lorsque l'identifiant fourni est absent ou n'est pas un entier
positif.

```json
{
  "errors": {
    "province_id": "Province invalide."
  }
}
```

## 3. Recherche de crèmeries

**Route :** `GET /api/stores`

Retourne les crèmeries correspondant aux filtres de recherche.

### Paramètres facultatifs

| Paramètre | Description |
|---|---|
| `q` | Texte recherché |
| `province_id` | Identifiant de la province |
| `city_id` | Identifiant de la ville |
| `categories[]` | Identifiants des catégories |
| `sort` | Tri : `name`, `rating`, `newest` ou `proximity` |
| `latitude` | Latitude de l'utilisateur, entre -90 et 90 degrés |
| `longitude` | Longitude de l'utilisateur, entre -180 et 180 degrés |

Le tri par défaut est `name`.

Le tri `proximity` nécessite une latitude et une longitude valides.
Les crèmeries sont alors classées de la plus proche à la plus éloignée.
Les crèmeries sans coordonnées géographiques sont placées à la fin
des résultats.

Si les coordonnées de l'utilisateur sont absentes ou invalides,
le tri par nom est appliqué.

### Exemples de requêtes

Recherche par nom :

`GET /api/stores?q=Chaeban+Ice+Cream`

Tri par proximité :

`GET /api/stores?sort=proximity&latitude=45.546778&longitude=-73.575704`

### Réponse HTTP 200

```json
{
  "shops": [
    {
      "id": 9,
      "name": "Chaeban Ice Cream",
      "description": "Glacier familial de Winnipeg fabriquant ses crèmes glacées localement.",
      "image": {
        "url": "https://images.pexels.com/photos/23531335/pexels-photo-23531335.jpeg",
        "caption": "Chaeban Ice Cream"
      },
      "address": {
        "street": "390 Osborne Street",
        "city": "Winnipeg",
        "province": "Manitoba"
      },
      "average_rating": 4.5,
      "categories": ["Gelato", "Sans produits laitiers"],
      "is_favorite": null
    }
  ]
}
```

La propriété `is_favorite` indique si la crèmerie
fait partie des favoris du client connecté :

- `true` : la crèmerie est dans ses favoris.
- `false` : la crèmerie n'est pas dans ses favoris.
- `null` : l'utilisateur n'est pas connecté
  ou n'a pas le rôle client.

La propriété `average_rating` vaut `null` lorsque
la crèmerie n'a aucun avis.

Si aucune crèmerie ne correspond aux filtres :

```json
{
  "shops": []
}
```

### Réponse HTTP 500

Retournée en cas d'erreur lors de la recherche dans la base de données.

```json
{
  "errors": {
    "general": "Impossible de charger les crèmeries."
  }
}
```

## 4. Routes hybrides : favoris et avis

Ces routes fonctionnent avec et sans JavaScript.

Le paramètre `format=json` est envoyé dans les données du formulaire
pour demander une réponse JSON.

### 4.1. Gestion des favoris

**Routes :**

- `POST /shops/{id}/favorites` : ajouter un favori.
- `POST /shops/{id}/favorites/delete` : retirer un favori.

Ces opérations sont réservées aux clients connectés.

#### Réponse HTTP 200 — Ajout

```json
{
  "favorite": true,
  "message": "Crèmerie ajoutée aux favoris."
}
```

#### Réponse HTTP 200 — Retrait

```json
{
  "favorite": false,
  "message": "Crèmerie retirée des favoris."
}
```

#### Réponses d'erreur

| Code HTTP | Description |
|---|---|
| 401 | Utilisateur non connecté |
| 403 | Utilisateur sans le rôle client |
| 404 | Crèmerie introuvable |

**Exemple de réponse JSON — HTTP 401**

```json
{
  "errors": {
    "general": "Connectez-vous pour gérer vos favoris."
  }
}
```

### 4.2. Publication d'un avis

**Route :** `POST /shops/{id}/reviews`

Un client connecté peut publier un seul avis par crèmerie.

#### Paramètres de la requête

| Paramètre | Description |
|---|---|
| `rating` | Note comprise entre 1 et 5 |
| `text` | Commentaire de 1 à 400 caractères |
| `format` | `json` pour obtenir une réponse JSON |

#### Réponse HTTP 200

- `reviews` : liste actualisée des avis.
- `average_rating` : note moyenne actualisée.

Chaque avis contient les propriétés `id`, `user_id`,
`rating`, `comment`, `created_at`, `first_name`,
`last_name`, `date_iso` et `date_formatted`.

#### Réponses d'erreur

| Code HTTP | Description |
|---|---|
| 422 | Données du formulaire invalides |
| 409 | Le client a déjà publié un avis |
| 500 | Erreur d'enregistrement ou de récupération des avis |

Les erreurs HTTP 403 et 404 retournent une page HTML.

## 5. Format des erreurs

Les erreurs JSON des API utilisent une propriété `errors`.

Les erreurs associées à un champ utilisent le nom de ce champ comme clé.
Les erreurs générales utilisent la clé `general`.

Les codes HTTP permettent de distinguer les réponses réussies
des erreurs de requête ou du serveur.

## 6. API externe de géocodage

Le géocodage permet d'obtenir automatiquement les coordonnées
géographiques d'une crèmerie à partir de son adresse.

**Service utilisé :** API de géolocalisation du gouvernement du Canada.

**URL :** `https://geolocator.api.geo.ca/`

### Paramètres de la requête

| Paramètre | Description |
|---|---|
| `q` | Adresse, ville et code de la province |
| `lang` | Langue de la réponse (`fr`) |
| `keys` | Type de recherche (`locate`) |

### Fonctionnement

- Lors de la création d'une crèmerie, les coordonnées sont calculées
  automatiquement.
- Si l'adresse, la ville ou le code postal change, les coordonnées
  sont recalculées.
- Si l'adresse, la ville et le code postal restent inchangés, les coordonnées sont conservées.
- Si aucune adresse correspondante n'est trouvée ou si le service
  est indisponible, les coordonnées sont enregistrées à `NULL`.

### Prérequis techniques

- Extensions PHP `curl` et `mbstring` activées.
- Accès HTTPS au service externe avec des certificats SSL valides.
- Prise en charge de la fonction SQL `ST_Distance_Sphere` pour le tri par proximité.
- Pour le tri par proximité dans le navigateur : JavaScript activé,
  connexion HTTPS et autorisation d'accéder à la position de l'utilisateur.
