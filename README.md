# OSSUARY — boutique d'archive (projet PHP / SQL)

Démo en ligne : https://tangozozo.github.io/OSSUARY/

![Catalogue](docs/screenshots/catalogue.png)
![Fiche pièce](docs/screenshots/piece.png)
![Administration](docs/screenshots/admin.png)


Site e-commerce fictif (marque de vêtements d'archive, esthétique sombre) : catalogue, filtres, panier, commande avec gestion du stock, espace d'administration.
Projet de portfolio BUT Informatique 1re année. Aucune commande n'est réelle.

## Lancer le projet (2 commandes)
Prérequis : PHP 8.1+ avec l'extension `pdo_sqlite` (activée par défaut).

    php setup.php
    php -S localhost:8000 -t public

Ouvre http://localhost:8000. Admin : `admin@ossuary.test` / `ossuary` (page Admin).

## Fonctionnalités
- Catalogue filtrable par catégorie et saison, tri par prix
- Fiche pièce avec choix de taille et stock restant
- Panier en session, commande validée dans une transaction SQL (décrément de stock atomique, aucune survente possible)
- Back-office : ajout de pièces, modification du stock, suppression, liste des commandes

## Architecture
    public/    pages accessibles (index, piece, cart, checkout, admin) + css/
    src/       db.php (connexion PDO), helpers.php (sécurité, layout)
    database/  schema.sql (MCD → tables), ossuary.sqlite (générée par setup.php)
    setup.php  création de la base + données de départ

Modèle : `products` 1—N `order_items` N—1 `orders` ; `users` pour l'admin.

## Sécurité mise en place
- Requêtes préparées PDO partout (protection injection SQL)
- Échappement systématique en sortie `htmlspecialchars` (XSS)
- Jeton CSRF sur tous les formulaires POST
- Mots de passe hashés avec `password_hash` / `password_verify`, session régénérée à la connexion
- Valeurs de tri en liste blanche

## Passer à MySQL
Dans `src/db.php` remplace la ligne PDO par le DSN `mysql:host=...;dbname=ossuary;charset=utf8mb4`, remplace `AUTOINCREMENT` par `AUTO_INCREMENT` dans `schema.sql`, et `MAX(total, ?)` par `GREATEST(total, ?)` dans `admin.php`.

## Pistes d'amélioration (à écrire dans ton portfolio)
Upload d'images, pagination, tests PHPUnit, déploiement avec Docker, passage à un framework (Symfony/Laravel).

## Images
Les photos produits sont dans `public/img/` (une par pièce, champ `image` en base). Le back-office permet d'envoyer une photo pour une nouvelle pièce (JPEG, PNG ou WebP, 3 Mo max, type MIME vérifié côté serveur). Si tu as déjà lancé le projet, relance `php setup.php` pour recréer la base avec les images.
