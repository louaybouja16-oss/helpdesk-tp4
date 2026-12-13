# Recette fonctionnelle – TP Jour 5

- **Date** : 13/12/2026
- **Version testée** : branche `main`, avant le tag `v1.0.0`
- **Environnement** : PHP 8.3 (serveur intégré `php -S`), MariaDB 10.11, base `helpdesk` réinitialisée avec
  `database/schema.sql` puis `database/seed.sql`
- **Comptes utilisés** (fictifs) : `user@helpdesk.test` (utilisateur), `tech@helpdesk.test` (technicien)
- **Statuts** : PASS, FAIL, BLOCKED, N/A

## 1. Scénarios de recette

| ID | Scénario | Résultat attendu | Résultat observé | Statut | Preuve |
|---|---|---|---|---|---|
| REC-01 | Ouverture de l'application | La page d'accueil s'affiche sans erreur | Après connexion, `index.php` s'affiche (titre « Tickets – Helpdesk »), aucune erreur PHP | PASS | `captures/02-liste-tickets.png` |
| REC-02 | Affichage de la liste | Les tickets existants sont affichés | 3 tickets du jeu de démo affichés avec badges de priorité et de statut | PASS | `captures/02-liste-tickets.png` |
| REC-03 | Création valide | Le ticket est enregistré et identifiable | Ticket « Wi-Fi de l'open space &lt;b&gt;coupé&lt;/b&gt; » (priorité haute) créé avec l'**ID 4**, message « Ticket créé avec succès. ». En base : `4 / high / open / user_id 1` | PASS | `captures/04-detail-ticket.png` + requête SQL |
| REC-04 | Création invalide | Les champs obligatoires sont signalés, aucun ticket créé | Titre vide + description « court » : 2 messages affichés sous les champs. Nombre de tickets en base : 3 avant, 3 après | PASS (après correction ANO-02) | `captures/03-creation-invalide.png` |
| REC-05 | Détail d'un ticket | Les données du ticket sélectionné sont affichées | `ticket.php?id=4` affiche le ticket #4 (titre, auteur, dates, badges « Haute » / « Ouvert », description) | PASS | `captures/04-detail-ticket.png` |
| REC-06 | Identifiant inexistant | Une réponse contrôlée est présentée | `?id=99999` → page 404 « Ticket introuvable. » ; `?id=abc` → page 400 « Identifiant de ticket invalide. » | PASS | `captures/05-ticket-inexistant.png` |
| REC-07 | Changement de statut | Le statut est modifié selon les règles prévues | Utilisateur : pas de formulaire de statut (et 403 si on force la requête). Technicien : ticket #4 passé à « En cours », message « Statut mis à jour. », en base `in_progress` | PASS | `captures/06-changement-statut.png` |
| REC-08 | Accès non autorisé | Une page protégée n'est pas accessible sans autorisation | Sans session, `index.php` redirige vers `login.php`. Après déconnexion, même redirection. Accès au ticket d'un autre utilisateur → 403 (test `tests/security.php`) | PASS | `captures/01-connexion.png`, `tests/security.php` |

### Scénarios complémentaires

| ID | Scénario | Résultat observé | Statut |
|---|---|---|---|
| REC-09 | Base de données indisponible (mauvais mot de passe MySQL) | Page « Le service est momentanément indisponible » (HTTP 500), aucun chemin ni identifiant affiché | PASS (après correction ANO-01) |
| REC-10 | Priorité non prévue (`critique`) envoyée en POST | Refusée : « Priorité invalide. », rien en base | PASS |
| REC-11 | Statut non prévu (`hacked`) envoyé par un technicien | Refusé : « Statut invalide. », statut inchangé en base | PASS |
| REC-12 | Affichage sur écran réduit (390 px) | Menu replié (bouton burger), tableau défilable horizontalement | PASS – `captures/07-liste-mobile.png` |

## 2. Anomalies détectées

| ID | Description | Reproduction | Couche | Priorité | Statut |
|---|---|---|---|---|---|
| ANO-01 | Si MySQL est inaccessible, `login.php` affiche une erreur PHP brute « Uncaught RuntimeException » avec le chemin du fichier (`app/Database/Database.php:39`) | Arrêter MySQL ou mettre un mauvais `DB_PASSWORD` dans `.env`, ouvrir `login.php` | Configuration / point d'entrée (`bootstrap.php`) | Bloquante | Corrigée |
| ANO-02 | Un formulaire invalide n'affiche qu'**une seule** erreur à la fois, en haut de page et pas à côté du champ concerné | Créer un ticket avec titre vide **et** description « court » : seul « Le titre est obligatoire. » apparaît | Service (`TicketService::validate`) + Vue (`tickets/form.php`) | Majeure | Corrigée |
| ANO-03 | Statuts et priorités affichés en codes techniques anglais (`in_progress`, `urgent`) sans distinction visuelle | Ouvrir la liste des tickets | Vue | Mineure | Corrigée |
| ANO-04 | Pas de lien de navigation « Tickets » / « Nouveau ticket » dans la barre ; tableau qui déborde sur mobile | Ouvrir l'application en 390 px de large | Vue (layout) | Mineure | Corrigée |
| ANO-05 | Bootstrap chargé depuis un CDN : l'interface n'a plus de style sans accès Internet (constaté dans l'environnement de test) | Lancer l'application sans accès à `cdn.jsdelivr.net` | Vue (layout) | Mineure | Corrigée |

## 3. Corrections et non-régression

- **ANO-01** : ajout d'un gestionnaire global d'exceptions dans `bootstrap.php` (`set_exception_handler`) qui
  écrit le détail dans le journal du serveur (`error_log`) et affiche la page générique `templates/fatal.php`.
  `display_errors` est désactivé par l'application. Rejoué : REC-09 PASS, et REC-01 à REC-08 toujours PASS.
- **ANO-02** : nouvelle classe `App\Services\ValidationException` qui regroupe les erreurs par champ ;
  `TicketService::validate()` vérifie toutes les règles avant de lever l'exception ; le formulaire affiche
  chaque message sous son champ (`is-invalid` / `invalid-feedback`). Rejoué : titre vide → refusé,
  titre valide → créé (REC-03 et REC-04). Test ajouté dans `tests/ticket-crud.php`.
- **ANO-03** : classe de présentation `App\View\Labels` (libellés français + badges Bootstrap). Le texte
  reste toujours affiché dans le badge (pas d'information portée par la couleur seule).
- **ANO-04** : barre de navigation responsive avec liens « Tickets » et « Nouveau ticket », fil d'Ariane
  sur le détail, `table-responsive` sur la liste.
- **ANO-05** : Bootstrap 5.3.3 intégré dans `public/assets/vendor/bootstrap/` (licence MIT incluse).

Tests automatisés rejoués après corrections :

```
php tests/connection.php      → 7 réussi(s), 0 échec(s)
php tests/ticket-crud.php     → 18 réussi(s), 0 échec(s)
php tests/authentication.php  → 8 réussi(s), 0 échec(s)
php tests/security.php        → 18 réussi(s), 0 échec(s)
```

## 4. Limites connues

- Pas d'attribution d'un ticket à un technicien (fonction non développée).
- Pas de recherche, de filtres ni de pagination (partie complémentaire non réalisée).
- Pas de gestion des utilisateurs depuis l'interface : les comptes sont créés par `database/seed.sql`.
- Les tests sont des scripts PHP simples (pas de PHPUnit) et utilisent la base configurée dans `.env`.
