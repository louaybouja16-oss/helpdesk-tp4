# Revue de sécurité – TP Jour 5

Revue réalisée le 13/12/2026 sur la branche `main`.

## 1. Checklist

| # | Contrôle | État | Où / comment |
|---|---|---|---|
| 1 | Requêtes PDO préparées pour toutes les données saisies | ✅ OK | `TicketRepository` et `UserRepository` : `prepare()` + `execute([...])`. Seul `findAll()` utilise `query()`, sans aucune donnée variable. `ATTR_EMULATE_PREPARES = false`. |
| 2 | Données affichées échappées avec `htmlspecialchars` | ✅ OK | Fonction `e()` (`ENT_QUOTES`, `UTF-8`) utilisée dans toutes les vues ; les badges passent aussi par `e()`. Identifiants affichés castés en `(int)`. |
| 3 | Champs obligatoires contrôlés côté serveur | ✅ OK | `TicketService::validate()` (titre, description ≥ 10 caractères, priorité). Le formulaire a `novalidate` : les contrôles serveur ont été testés sans l'aide du navigateur. |
| 4 | Statut et priorité dans une liste autorisée | ✅ OK | `Ticket::PRIORITIES` / `Ticket::STATUSES` + `in_array(..., true)` dans le service, et `ENUM` en base. |
| 5 | Erreurs techniques non affichées à l'utilisateur | ✅ Corrigé (ANO-01) | `display_errors` à 0, gestionnaire global d'exceptions → page générique, détail dans `error_log`. Message de connexion générique « Connexion à la base impossible. ». |
| 6 | Identifiants MySQL absents du dépôt | ✅ OK | `.env` listé dans `.gitignore` ; seul `.env.example` (sans mot de passe) est versionné. Vérifié avec `git ls-files`. |
| 7 | Mots de passe hachés et pages protégées | ✅ OK | `password_hash()` / `password_verify()`, `session_regenerate_id(true)` à la connexion, `Session::requireLogin()` dans `TicketController`. Cookies `HttpOnly` + `SameSite=Lax` (+ `Secure` en HTTPS). |
| 8 | Modifications / suppressions en POST avec CSRF | ✅ OK | Statut, suppression et déconnexion refusées en GET (405). Jeton CSRF (`random_bytes(32)`, `hash_equals`) vérifié sur tous les formulaires, y compris la connexion. |
| 9 | Contrôle des droits côté serveur | ✅ OK | `AccessControl` : un utilisateur ne voit / modifie que ses tickets ; changement de statut réservé aux techniciens et admins ; vérifié dans le service, pas seulement en masquant les boutons. |

## 2. Tests réalisés

| Test | Résultat |
|---|---|
| Titre avec apostrophes (`Wi-Fi de l'open space`) | Enregistré et affiché correctement |
| Balises HTML dans le titre (`<b>coupé</b>`) | Affichées comme du texte (`&lt;b&gt;`), non interprétées |
| Injection SQL dans la description (`'; DROP TABLE tickets; --`) | Stockée comme simple texte, table intacte |
| Injection dans l'e-mail de connexion (`' OR '1'='1`) | Aucun utilisateur trouvé |
| Priorité non prévue (`critique`) | Refusée « Priorité invalide. » |
| Statut non prévu (`hacked`) | Refusé « Statut invalide. », statut inchangé |
| Champ envoyé sous forme de tableau (`title[]=x`) | Traité comme vide, refusé sans erreur PHP |
| Formulaire sans jeton / jeton incorrect | 403 « Requête non autorisée. » |
| Suppression en GET | 405 « Méthode non autorisée. » |
| Base inaccessible (mauvais mot de passe) | Page générique, ni mot de passe, ni requête, ni chemin affichés |

## 3. Corrections effectuées pendant la revue

- Ajout du gestionnaire global d'exceptions et de la page `templates/fatal.php` (ANO-01).
- Désactivation de `display_errors` par l'application.

## 4. Limites connues

- Pas de limitation du nombre de tentatives de connexion (risque de force brute).
- Le jeton CSRF est unique pour toute la session (pas de jeton par formulaire).
- Pas d'en-têtes de sécurité HTTP (Content-Security-Policy, X-Frame-Options) : à configurer sur le serveur web en production.
- Le serveur intégré `php -S` sert uniquement à la démonstration locale, pas à la production.
