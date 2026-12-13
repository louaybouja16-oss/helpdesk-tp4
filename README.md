# Helpdesk – TP Jour 4 (PHP 8 POO · MySQL · PDO · Sécurité)

Application de gestion de tickets d'assistance : les utilisateurs et les tickets sont enregistrés
dans MySQL via PDO, en respectant l'architecture en couches
**Controllers → Services → Repositories → MySQL**.

Partie réalisée : **Partie 1 – obligatoire (UC-04.1 à UC-04.6)**.

## 1. Prérequis

- PHP 8.2 ou plus (testé en PHP 8.3 / prévu pour 8.4)
- MySQL 8 ou MariaDB 10.6+
- Extensions PHP : `PDO` et `pdo_mysql`

Vérification :

```bash
php -v
php -r "print_r(PDO::getAvailableDrivers());"   # doit contenir mysql
```

## 2. Créer la base de données

```bash
mysql -u root -p < database/schema.sql
```

Le script crée la base `helpdesk` (InnoDB, utf8mb4) avec les tables `users` et `tickets`.

## 3. Configuration

```bash
cp .env.example .env
```

Puis adapter `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.
Le fichier `.env` est ignoré par Git : aucun mot de passe réel n'est publié.

## 4. Utilisateurs de test

```bash
php database/seed.php
```

| E-mail | Rôle | Mot de passe |
|---|---|---|
| user@helpdesk.test | user | MotDePasseTest123! |
| tech@helpdesk.test | technician | MotDePasseTest123! |
| admin@helpdesk.test | admin | MotDePasseTest123! |

Les mots de passe sont enregistrés hachés avec `password_hash()`.

## 5. Lancement

```bash
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000/login.php

## 6. Fonctionnalités

- Connexion / déconnexion (session régénérée, cookies HttpOnly + SameSite)
- Pages privées protégées (redirection vers `login.php`)
- Liste des tickets (un utilisateur voit les siens, technicien et admin voient tout)
- Création, consultation, modification et suppression de tickets
- Changement de statut (technicien / admin)
- Sécurité : requêtes préparées, échappement HTML, jeton CSRF, contrôle des droits côté serveur,
  actions sensibles uniquement en POST

## 7. Tests

```bash
php tests/connection.php       # UC-04.2 connexion PDO
php tests/ticket-crud.php      # UC-04.1, UC-04.3, UC-04.4 contraintes, CRUD, validations
php tests/authentication.php   # UC-04.5 authentification
php tests/security.php         # UC-04.6 injections SQL, XSS, CSRF, droits
```

Résultats observés : voir [docs/REPONSES.md](docs/REPONSES.md).

## 8. Arborescence

```
app/
  Controllers/   AuthController, TicketController
  Database/      Database (connexion PDO unique)
  Entities/      Ticket, User
  Repositories/  TicketRepository, UserRepository
  Security/      AccessControl, Csrf, Session, ForbiddenException
  Services/      TicketService, AuthService
config/          chargement du .env
database/        schema.sql, seed.php
docs/            explications, tests réalisés, questions de recul
public/          pages accessibles (login, logout, index, ticket...)
templates/       vues HTML (Bootstrap 5)
tests/           scénarios de test
```

## 9. Non réalisé

Les parties 2 (complémentaire) et 3 (avancée) du sujet ne sont pas traitées.
