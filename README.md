# ParaShop - Plateforme E-commerce Parapharmacie

Projet de stage : conception et développement d’une plateforme web de gestion des ventes pour parapharmacies.

## Stack

- Frontend : HTML5, CSS3, Bootstrap 5, JavaScript, Chart.js
- Backend : PHP pur
- Base de données : MySQL
- API : REST JSON
- Authentification API : JWT HS256
- Serveur : WAMP/XAMPP compatible

## Installation WAMP

Le projet a été généré dans :

```text
C:\Users\Dell\Documents\Codex\app_stage
```

Le dossier cible indiqué est :

```text
C:\wamp64\www\dev_web\app_stage
http://localhost/dev_web/app_stage/
```

Dans WAMP, importer :

```sql
SOURCE database/schema.sql;
SOURCE database/seed.sql;
```

Vérifier la configuration MySQL dans :

```text
app/config.php
```

## Comptes de démonstration

Mot de passe pour tous les comptes :

```text
password123
```

- Admin : `admin@parashop.test`
- Client : `client@parashop.test`

## Fonctionnalités

- Catalogue public sans authentification
- Recherche par mot-clé, catégorie et marque
- Fiche produit avec description, photos, disponibilité et conseils d’utilisation
- Panier côté navigateur
- Authentification requise à la validation de commande
- Création de compte client au premier achat
- Historique des commandes client
- Profil client modifiable
- Administration sécurisée
- CRUD catégories, marques et produits
- Upload sécurisé d’images produits
- Gestion des stocks et ruptures
- Gestion des clients
- Suivi et changement de statut des commandes
- Dashboard : chiffre d’affaires, commandes, clients, ruptures, ventes par période, top produits, statuts
- API REST avec JWT

## API REST

Connexion JWT :

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "client@parashop.test",
  "password": "password123"
}
```

Produits :

```http
GET /api/products
GET /api/products/1
```

Commandes avec JWT :

```http
GET /api/orders
Authorization: Bearer TOKEN
```

Créer une commande :

```http
POST /api/orders
Authorization: Bearer TOKEN
Content-Type: application/json

{
  "name": "Client Demo",
  "email": "client@parashop.test",
  "phone": "+212 600 000 002",
  "address": "12 Rue Santé, Casablanca",
  "payment_method": "cash_on_delivery",
  "items": [
    { "id": 1, "qty": 2 }
  ]
}
```

## Notes sécurité

- Mots de passe hashés avec `password_hash`
- Requêtes SQL préparées avec PDO
- CSRF sur les formulaires web
- JWT signé pour l’API
- Uploads limités à JPG, PNG, WEBP
- Stock verrouillé avec `FOR UPDATE` pendant la création de commande
- Snapshots des produits dans les lignes de commande
