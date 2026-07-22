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


Le dossier cible indiqué est :

```text
C:\wamp64\www\dev_web\ParaShop
http://localhost/dev_web/ParaShop/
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

Mot de passe pour l'Admin :

```text
password123
```

- Admin : `admin@parashop.test`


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


  

## Notes sécurité

- Mots de passe hashés avec `password_hash`
- Requêtes SQL préparées avec PDO
- CSRF sur les formulaires web
- JWT signé pour l’API
- Uploads limités à JPG, PNG, WEBP
- Stock verrouillé avec `FOR UPDATE` pendant la création de commande
- Snapshots des produits dans les lignes de commande
