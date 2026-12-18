<div align="center">

# OSSUARY

**Boutique e-commerce full-stack d'archive sombre en PHP 8.1+ natif, PDO SQLite, checkout transactionnel atomique et back-office d'administration.**

[![Démo statique](https://img.shields.io/badge/D%C3%A9mo_Statique-GitHub_Pages-111111?style=flat-square&logo=githubpages&logoColor=white)](https://tangozozo.github.io/OSSUARY/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)](#démarrage-rapide)
[![SQLite](https://img.shields.io/badge/Base-SQLite_PDO-003B57?style=flat-square&logo=sqlite&logoColor=white)](#modèle-de-données--checkout)
[![Zéro Framework](https://img.shields.io/badge/D%C3%A9pendances-0-10b981?style=flat-square)](#architecture)

[🇬🇧 English](README.md) · **🇫🇷 Français** · [Démo statique](https://tangozozo.github.io/OSSUARY/) · [Captures](#captures-décran) · [Fonctionnalités](#fonctionnalités-clés) · [Sécurité](#sécurité-mise-en-place) · [Démarrage rapide](#démarrage-rapide)

<br />

<img src="docs/screenshots/catalogue.png" alt="Interface catalogue d'archive OSSUARY" width="100%" />

</div>

---

## Présentation

**OSSUARY** est une boutique e-commerce fictive de vêtements d'archive à l'esthétique sombre, développée intégralement en **PHP natif et SQLite** sans framework ni ORM. Conçue pour démontrer une modélisation relationnelle propre, une sécurité applicative complète et une gestion de stock sans condition de course, elle inclut un catalogue filtrable, un panier en session, un passage de commande SQL atomique et un espace d'administration protégé.

> [!NOTE]
> Projet de portfolio académique (BUT Informatique 1re année). Toutes les pièces, tarifs et commandes sont fictifs.

## Captures d'écran

| Fiche pièce & tailles | Back-office d'administration |
| :---: | :---: |
| <img src="docs/screenshots/piece.png" alt="Fiche produit OSSUARY" width="100%" /> | <img src="docs/screenshots/admin.png" alt="Panneau d'administration OSSUARY" width="100%" /> |

## Fonctionnalités clés

- **Catalogue d'archive filtrable :** Filtrage par catégorie et saison, tri par prix protégé par liste blanche côté serveur.
- **Fiche pièce & suivi de stock :** Sélection de taille, affichage du stock restant en temps réel et visuels produits (`public/img/`).
- **Panier en session & checkout atomique :** Validation de commande dans une **transaction SQL** explicite décrémentant les stocks de façon atomique (aucune survente possible).
- **Back-office admin (`public/admin.php`) :** Tableau de bord authentifié pour créer des pièces, téléverser des photos (JPEG / PNG / WebP, 3 Mo max, type MIME vérifié côté serveur), ajuster les stocks, supprimer des articles et consulter les commandes.

## Modèle de données & checkout

```mermaid
erDiagram
    PRODUCTS ||--o{ ORDER_ITEMS : "référencé dans"
    ORDERS ||--|{ ORDER_ITEMS : "contient"
    USERS {
        int id PK
        string email UK
        string password_hash
    }
    PRODUCTS {
        int id PK
        string name
        string category
        string season
        int price_cents
        int stock
        string image
    }
    ORDERS {
        int id PK
        string customer_email
        int total_cents
        datetime created_at
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        string size
        int quantity
    }
```

## Sécurité mise en place

| Risque | Protection implémentée |
| :--- | :--- |
| **Injection SQL** | 100 % requêtes préparées `PDO` sur toute l'application |
| **Faille XSS** | Échappement systématique en sortie via `htmlspecialchars` dans les helpers |
| **CSRF** | Jeton CSRF par session vérifié sur chaque formulaire `POST` |
| **Mots de passe & sessions** | `password_hash` / `password_verify` + `session_regenerate_id` à la connexion |
| **Manipulation de paramètres** | Liste blanche stricte sur les colonnes et directions de tri |
| **Upload malveillant** | Vérification MIME côté serveur (JPEG/PNG/WebP) et limite à 3 Mo |

## Architecture

```text
OSSUARY/
├── setup.php              # Initialise le schéma SQLite et insère le catalogue de départ
├── database/
│   ├── schema.sql         # Schéma relationnel (products, orders, order_items, users)
│   └── ossuary.sqlite     # Base SQLite locale générée
├── src/
│   ├── db.php             # Initialisation de la connexion PDO
│   └── helpers.php        # Auth, jetons CSRF, échappement HTML et gabarits communs
├── public/                # Racine web (index.php, piece.php, cart.php, checkout.php, admin.php)
│   ├── css/               # Feuille de style éditoriale sombre
│   └── img/               # Photographies produits
└── docs/screenshots/      # Captures catalogue, fiche pièce et administration
```

## Démarrage rapide

Nécessite **PHP 8.1+** avec l'extension `pdo_sqlite` activée (par défaut dans PHP).

```bash
git clone https://github.com/Tangozozo/OSSUARY.git
cd OSSUARY
php setup.php
php -S localhost:8000 -t public
```

Ouvre [http://localhost:8000](http://localhost:8000) dans ton navigateur.

- **Compte admin par défaut :** `admin@ossuary.test` / `ossuary` (via le lien **Admin**).
- Relance `php setup.php` à tout moment pour réinitialiser la base SQLite et le catalogue de départ.

### Migrer vers MySQL

Pour basculer de SQLite à MySQL :
1. Remplace le DSN PDO dans `src/db.php` par `mysql:host=...;dbname=ossuary;charset=utf8mb4`.
2. Remplace `AUTOINCREMENT` par `AUTO_INCREMENT` dans `database/schema.sql`.
3. Remplace `MAX(total, ?)` (SQLite) par `GREATEST(total, ?)` dans `public/admin.php`.

---

<div align="center">

Développé par **[Tanguy Delalandre](https://tangozozo.github.io/portfolio/)** · [GitHub](https://github.com/Tangozozo)

</div>
