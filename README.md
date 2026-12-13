# Helpdesk

## Présentation

Helpdesk est une application web de gestion des demandes d'assistance informatique (tickets).
Les utilisateurs déposent un ticket et suivent son évolution ; les techniciens consultent toutes les
demandes et font évoluer leur statut.

Projet réalisé en PHP 8 orienté objet avec une architecture en couches :
**Controllers → Services → Repositories → MySQL**.

## Fonctionnalités disponibles

| Fonction | État |
|---|---|
| Connexion / déconnexion | Fonctionnel |
| Pages privées protégées (redirection vers la connexion) | Fonctionnel |
| Liste des tickets (un utilisateur voit les siens, technicien et admin voient tout) | Fonctionnel |
| Création d'un ticket avec validation (titre, description, priorité) | Fonctionnel |
| Détail d'un ticket | Fonctionnel |
| Modification d'un ticket | Fonctionnel |
| Changement de statut (technicien et administrateur) | Fonctionnel |
| Suppression (auteur si le ticket est encore ouvert, ou administrateur) | Fonctionnel |
| Attribution à un technicien, recherche, filtres, pagination | Non réalisé |

Rôles : `user` (utilisateur), `technician` (technicien), `admin` (administrateur).

## Technologies

- PHP 8 (POO, `declare(strict_types=1)`, autoloader PSR-4 maison, sans Composer)
- MySQL / MariaDB avec PDO
- Bootstrap 5.3.3 (fourni dans `public/assets/vendor/bootstrap`, fonctionne sans Internet)

## Prérequis

- PHP **8.2 ou plus** (testé en 8.3, prévu pour 8.4)
- Extensions PHP : `pdo` et `pdo_mysql`
- MySQL 8 ou MariaDB 10.6+

```bash
php -v
php -m        # doit contenir PDO et pdo_mysql
```

Sous WAMP : vérifier que l'extension `pdo_mysql` est cochée dans le menu PHP > Extensions.

## Installation

```bash
git clone https://github.com/louaybouja16-oss/helpdesk-tp4.git
cd helpdesk-tp4
```

## Configuration de la base de données

1. Créer la base et les tables (le script crée la base `helpdesk`, InnoDB, utf8mb4) :

   ```bash
   mysql -u root -p < database/schema.sql
   ```

   ⚠️ Le script supprime puis recrée les tables `users` et `tickets` : ne pas l'exécuter sur une base contenant des données à conserver.

2. Importer les données de démonstration fictives :

   ```bash
   mysql -u root -p helpdesk < database/seed.sql
   ```

   (Alternative : `php database/seed.php`, une fois le fichier `.env` créé.)

3. Configurer la connexion sans publier de secret :

   ```bash
   cp .env.example .env      # sous Windows : copy .env.example .env
   ```

   Puis modifier `.env` (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`).
   Le fichier `.env` est ignoré par Git.

## Lancement

```bash
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000/login.php

Le serveur intégré de PHP sert uniquement au développement et à la démonstration locale.
Si la base est inaccessible, l'application affiche « Le service est momentanément indisponible » :
vérifier que MySQL est démarré et que `.env` est correct.

## Comptes de démonstration (fictifs uniquement)

| E-mail | Rôle | Mot de passe |
|---|---|---|
| user@helpdesk.test | Utilisateur | MotDePasseTest123! |
| tech@helpdesk.test | Technicien | MotDePasseTest123! |
| admin@helpdesk.test | Administrateur | MotDePasseTest123! |

Les mots de passe sont stockés uniquement sous forme de hash (`password_hash`).

## Tests et recette

Scripts de test (ils utilisent la base configurée dans `.env` et créent leurs propres données de test) :

```bash
php tests/connection.php       # connexion PDO
php tests/ticket-crud.php      # contraintes SQL, CRUD, validations métier
php tests/authentication.php   # authentification et session
php tests/security.php         # injections SQL, XSS, CSRF, droits
```

Documents :

- [docs/recette-j5.md](docs/recette-j5.md) : scénarios de recette, anomalies et corrections
- [docs/revue-securite-j5.md](docs/revue-securite-j5.md) : checklist de sécurité
- [docs/bilan-j5.md](docs/bilan-j5.md) : checklist de livraison et questions de recul
- [docs/REPONSES.md](docs/REPONSES.md) : explications et questions du Jour 4
- [docs/captures/](docs/captures) : captures d'écran des pages principales

## Arborescence

```
app/
  Controllers/   AuthController, TicketController (requête HTTP → service → vue)
  Database/      Database (connexion PDO unique)
  Entities/      Ticket, User
  Repositories/  TicketRepository, UserRepository (SQL uniquement)
  Security/      AccessControl, Csrf, Session
  Services/      TicketService, AuthService, ValidationException (règles métier)
  View/          Labels (libellés et badges)
config/          chargement du fichier .env
database/        schema.sql, seed.sql, seed.php
docs/            recette, revue de sécurité, bilan, captures
public/          points d'entrée (login, index, ticket...) et assets
templates/       vues HTML Bootstrap
tests/           scripts de test
```

## Limites connues

- Pas d'attribution d'un ticket à un technicien, pas d'historique des changements de statut.
- Pas de recherche, de filtres ni de pagination.
- Pas de gestion des utilisateurs dans l'interface (comptes créés par le script SQL).
- Pas de limitation des tentatives de connexion.
- Tests sous forme de scripts PHP simples (pas de PHPUnit).

## Auteur et contexte pédagogique

Louay Boujaid – IPSSI Montpellier, BTC 29.
Module « Développement PHP 8 orienté objet », projet fil rouge Helpdesk (TP Jours 4 et 5).
