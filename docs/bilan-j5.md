# Bilan de livraison – TP Jour 5

## 1. Livraison

| Élément | Valeur |
|---|---|
| Dépôt | https://github.com/louaybouja16-oss/helpdesk-tp4 |
| Branche | `main` |
| Tag | `v1.0.0` – Livraison finale Helpdesk |
| Commit final | voir le commit pointé par le tag `v1.0.0` sur GitHub |

## 2. État des fonctionnalités

| Fonction | État |
|---|---|
| Connexion / déconnexion | Fonctionnel |
| Protection des pages privées | Fonctionnel |
| Liste des tickets (selon le rôle) | Fonctionnel |
| Création d'un ticket avec validation | Fonctionnel |
| Détail d'un ticket | Fonctionnel |
| Modification d'un ticket (titre, description, priorité) | Fonctionnel |
| Changement de statut (technicien / admin) | Fonctionnel |
| Suppression (auteur si ticket ouvert, ou admin) | Fonctionnel |
| Attribution à un technicien | Non réalisé |
| Recherche / filtres / pagination | Non réalisé (partie complémentaire) |
| Gestion des utilisateurs dans l'interface | Non réalisé |

## 3. Checklist de livraison

| Contrôle | État | Preuve |
|---|---|---|
| L'application démarre localement | ✅ | `php -S localhost:8000 -t public` |
| La connexion à MySQL fonctionne | ✅ | `php tests/connection.php` |
| La liste des tickets est consultable | ✅ | REC-02 |
| La création d'un ticket valide fonctionne | ✅ | REC-03 (ID 4) |
| Les données invalides sont refusées | ✅ | REC-04, REC-10, REC-11 |
| Le détail d'un ticket est cohérent | ✅ | REC-05 |
| Les fonctions de statut sont testées | ✅ | REC-07 |
| Les requêtes utilisant des entrées sont préparées | ✅ | `revue-securite-j5.md` |
| Les données affichées sont échappées | ✅ | `revue-securite-j5.md` |
| Aucun secret n'est versionné | ✅ | `.env` dans `.gitignore` |
| Les scripts SQL sont présents et utilisables | ✅ | import testé sur une base vide |
| Le README permet l'installation | ✅ | procédure suivie sur une base vide |
| Les limites connues sont documentées | ✅ | README + recette |
| Le dépôt GitHub est à jour | ✅ | tag `v1.0.0` |

## 4. Questions de recul

1. **Scénario qui a détecté le défaut le plus important** : le scénario « base de données indisponible »
   (REC-09). Avec un mauvais mot de passe MySQL, la page de connexion affichait une erreur PHP brute avec le
   chemin d'un fichier du projet.
2. **Couche responsable** : le point d'entrée de l'application (`bootstrap.php`). La classe `Database`
   transformait bien l'erreur PDO en message générique, mais aucune couche ne rattrapait cette exception
   avant qu'elle n'arrive à PHP, qui l'affichait. La correction a donc été faite au niveau global, avec un
   gestionnaire d'exceptions, plutôt qu'en ajoutant des `try/catch` dans chaque contrôleur.
3. **Validation navigateur vs serveur** : la validation dans le navigateur (`required`, `maxlength`) sert
   le confort de l'utilisateur mais se contourne facilement (outils du navigateur, `curl`). La validation
   côté serveur est la seule qui protège réellement les données.
4. **Requête préparée vs validation métier** : la requête préparée empêche une valeur de modifier le SQL,
   mais elle enregistre n'importe quelle valeur « propre » : un titre vide ou une priorité inconnue. Seule la
   validation métier vérifie que la donnée a du sens.
5. **Échapper au moment de l'affichage** : une même donnée peut être utilisée en HTML, en SQL, en JSON… On
   stocke la donnée brute et on l'échappe selon le contexte au moment où on l'affiche. Échapper avant
   l'enregistrement abîmerait les données et risquerait un double échappement.
6. **Contenu du README** : prérequis (versions PHP/MySQL, extensions), création de la base et import des
   scripts, configuration sans secret (`.env.example`), commande de lancement, comptes de démonstration,
   fonctionnalités disponibles, tests et limites connues.
7. **Fonctionnalités terminées, partielles, non réalisées** : voir le tableau de la section 2.
8. **Amélioration prioritaire** : ajouter l'attribution d'un ticket à un technicien avec un historique des
   changements de statut, puis la recherche et la pagination pour les listes longues.
