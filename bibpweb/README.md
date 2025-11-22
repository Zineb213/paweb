Bibliothèque de Jeux Vidéo
==========================

Ce dépôt contient une application web complète permettant de répertorier, filtrer et consulter des fiches de jeux vidéo. Elle repose sur un stack classique **PHP / MySQL / HTML / CSS / JavaScript** et est pensée pour tourner sur un environnement XAMPP ou équivalent.

## Démarrage rapide

### Mode démo 100 % statique

1. Ouvrir `public/index-static.html` directement dans le navigateur (double-clic ou via `file://`).
2. Les données proviennent du fichier `assets/js/app-static.js` : aucun serveur n'est nécessaire.
3. Les pages `public/login.php` et `public/signup.php` peuvent être ouvertes de la même manière pour prévisualiser les formulaires (sans traitement serveur).

### Mode complet PHP + MySQL

1. Copier le dossier `bibpweb` dans `xampp/htdocs` (ou dans le dossier web de votre serveur Apache/PHP).
2. Démarrer Apache et MySQL depuis le panneau XAMPP.
3. Importer `data/seed.sql` (phpMyAdmin > Importer ou `mysql -u root < data/seed.sql`). Ce script crée la base `bibpweb`, les tables `games` **et** `users`, dépose huit jeux de démonstration et un compte utilisateur.
4. Vérifier/adapter les identifiants dans `config/app.php`.
5. Accéder au site via `http://localhost/bibpweb/public/` :
   - `index.php` consomme l'API PHP `public/api/games.php` (fetch AJAX) avec MySQL.
   - `game.php?id=...` affiche la fiche détaillée et, si connecté, le lien de téléchargement.
   - `login.php` / `signup.php` écrivent en base (`users`) puis redirigent sur la page demandée.

## Structure

```
.
├── assets/
│   ├── css/styles.css
│   ├── js/app.js
│   └── img/   (images optionnelles)
├── config/
│   └── app.php        (paramètres de connexion DB)
├── data/
│   └── seed.sql       (script d'initialisation MySQL)
├── public/
│   ├── index.php      (liste + filtres)
│   ├── game.php       (fiche détaillée)
│   └── api/
│       └── games.php  (endpoint JSON pour la recherche)
├── src/
│   ├── Database.php   (singleton PDO)
│   └── GameRepository.php
└── README.md
```

## Fonctionnalités clés

- **Liste de jeux** sous forme de cartes responsive.
- **Filtres dynamiques** (genre, taille, année) + **recherche instantanée** par titre.
- **Page détail** d'un jeu avec description, informations techniques et lien de téléchargement.
- **API PHP** retournant les jeux au format JSON pour la partie front (fetch AJAX).
- Gestion d'erreurs avec `try/catch` et réponses uniformisées.

## Tests rapides

1. Ouvrir `http://localhost/bibpweb/public/`.
2. Utiliser la barre de recherche ou les filtres.
3. Cliquer sur un jeu pour afficher `game.php?id=...`.
4. Tester l'authentification via `login.php` / `signup.php`. Un compte démo est fourni : `demo@bibpweb.local` / `demo1234`.

## Personnalisation

- Ajouter vos visuels dans `assets/img`.
- Etendre le modèle `games` en modifiant `data/seed.sql` et `src/GameRepository.php`.
- Ajouter d'autres pages (ex: authentification) en réutilisant la structure existante.

## Authentification

- Les utilisateurs sont stockés dans la table `users` (cf. `data/seed.sql`).
- Les mots de passe sont hachés avec `password_hash` (BCRYPT).
- `public/signup.php` crée un compte, initialise la session puis redirige (paramètre `redirect`).
- `public/login.php` vérifie les identifiants, démarre la session et renvoie vers la page d'origine.
- `public/logout.php` détruit simplement la session et redirige (par défaut vers `index.php`).

Bon développement ! 🎮

