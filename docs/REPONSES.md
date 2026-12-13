# TP Jour 4 – Explications, tests réalisés et questions de recul

## UC-04.1 – Base de données

**Clés primaires** : `users.id` et `tickets.id` (INT UNSIGNED AUTO_INCREMENT).

**Clé étrangère** : `tickets.user_id` → `users.id` (`fk_ticket_user`, `ON DELETE RESTRICT`).
Un utilisateur qui possède des tickets ne peut pas être supprimé.

**Pourquoi l'e-mail est unique ?** L'e-mail sert d'identifiant de connexion : deux comptes avec le
même e-mail rendraient l'authentification ambiguë.

**Pourquoi un ticket ne peut pas exister sans utilisateur ?** Chaque demande doit avoir un auteur pour
être suivie et pour contrôler qui a le droit de la consulter. La colonne est `NOT NULL` et la clé
étrangère refuse un `user_id` qui n'existe pas.

**Autres contraintes** : `NOT NULL` sur les champs obligatoires, `ENUM` pour limiter les valeurs du
rôle, de la priorité et du statut, valeurs par défaut (`user`, `normal`, `open`), dates gérées par
MySQL (`CURRENT_TIMESTAMP`, `ON UPDATE`), index sur `status`, `user_id` et `created_at`.

## Tests réalisés et résultats observés

| Test | Résultat |
|---|---|
| Connexion PDO avec bons paramètres | OK |
| Plusieurs appels → même connexion | OK |
| Base incorrecte → message générique « Connexion à la base impossible. » sans identifiants | OK |
| Ticket avec un utilisateur inexistant | Refusé (erreur 1452, clé étrangère) |
| Deux utilisateurs avec le même e-mail | Refusé (erreur 1062, UNIQUE) |
| Create / Read / Update / Delete d'un ticket | OK |
| Recherche d'un id inexistant | `null` |
| Titre vide, description trop courte, priorité inconnue, auteur inexistant | Refusés par le service |
| Nouveau ticket | Statut forcé à `open` |
| Connexion valide / e-mail inconnu / mauvais mot de passe | OK / refusé / refusé |
| Page privée sans session | Redirection vers `login.php` |
| Contenu de la session | id, prénom, nom, e-mail, rôle (pas de mot de passe) |
| Déconnexion puis accès à une page privée | Redirection vers `login.php` |
| Titre avec apostrophe | Enregistré correctement |
| Injection SQL (`'; DROP TABLE tickets; --`) | Stockée comme simple texte |
| Titre contenant des balises HTML | Affiché échappé (`&lt;b&gt;`) |
| Formulaire sans jeton / jeton incorrect | 403 « Requête non autorisée. » |
| Accès / modification / suppression du ticket d'un autre utilisateur | Refusé (403) |
| Suppression en GET | 405 « Méthode non autorisée. » |

## Questions de recul

1. **Entité vs repository** : l'entité représente une donnée métier (un ticket et ses propriétés) ;
   le repository s'occupe de l'enregistrer et de la récupérer dans la base.
2. **Pas de SQL dans les contrôleurs** : le contrôleur gère la requête HTTP et la réponse. Mettre le
   SQL ailleurs (repository) évite de dupliquer le code, facilite les tests et la maintenance.
3. **Rôle de PDO** : interface commune pour dialoguer avec la base (connexion, requêtes préparées,
   transactions, gestion des erreurs par exceptions).
4. **Requête préparée vs concaténation** : avec une requête préparée, les valeurs sont envoyées
   séparément du SQL, elles ne peuvent donc pas modifier la requête. La concaténation permet les
   injections SQL.
5. **Clé étrangère users/tickets** : garantit qu'un ticket appartient toujours à un utilisateur
   existant (intégrité des données).
6. **Mot de passe en clair vs haché** : en clair, une fuite de la base révèle tous les mots de passe ;
   un hash est irréversible, on ne peut que vérifier si un mot de passe correspond.
7. **password_hash() / password_verify()** : le premier crée un hash sécurisé avec un sel aléatoire,
   le second vérifie un mot de passe saisi par rapport à ce hash.
8. **Régénérer l'id de session** : empêche la fixation de session (un attaquant qui connaîtrait
   l'ancien identifiant ne peut pas récupérer la session connectée).
9. **Modifier le ticket d'un autre** : ce serait une faille d'autorisation (confidentialité et
   intégrité des données) ; il faut donc vérifier les droits côté serveur.
10. **Jeton CSRF** : prouve que le formulaire a bien été envoyé depuis notre application, et pas
    depuis un site malveillant qui utiliserait la session de l'utilisateur.
11. **Validation métier vs validation des données** : la validation des données vérifie le format
    (type, présence, longueur) de ce que le navigateur envoie ; la validation métier vérifie les règles
    de l'entreprise (statut initial `open`, priorité autorisée, auteur existant, droits).
12. **Transaction SQL** : regroupe plusieurs requêtes pour qu'elles soient toutes validées
    (`commit`) ou toutes annulées (`rollBack`) : la base n'est jamais dans un état incohérent.
