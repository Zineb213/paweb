<?php

declare(strict_types=1);

use Bibpweb\Auth;
use Bibpweb\GameRepository;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/GameRepository.php';
require __DIR__ . '/../src/Auth.php';
require __DIR__ . '/../src/UserRepository.php';

Auth::start();
$currentUser = Auth::user();
$currentPath = $_SERVER['REQUEST_URI'] ?? 'index.php';
$logoutRedirect = rawurlencode($currentPath);

$repository = new GameRepository();

$favoriteIds = [];
if ($currentUser) {
    $userRepo = new Bibpweb\UserRepository();
    $favorites = $userRepo->getFavoritesByUserId((int) $currentUser['id']);
    $favoriteIds = array_map(fn($g) => (int) $g['id'], $favorites);
}

$filters = [
    'search' => $_GET['search'] ?? null,
    'genre' => $_GET['genre'] ?? 'all',
    'size' => $_GET['size'] ?? 'all',
    'year' => $_GET['year'] ?? 'all',
];

$games = $repository->findAll($filters);

$genres = array_unique(array_map(fn($game) => $game['genre'], $repository->findAll()));
$sizes = array_unique(array_map(fn($game) => $game['file_size'], $repository->findAll()));
$years = array_unique(array_map(fn($game) => $game['release_year'], $repository->findAll()));

sort($genres);
sort($sizes);
rsort($years);

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque de Jeux Vidéo</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body data-authenticated="<?= $currentUser ? 'true' : 'false' ?>">
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="./">🎮 Bibliothèque</a>
            <nav class="site-nav">
                <a href="#catalogue">Catalogue</a>
                <a href="#experience">Expérience</a>
            </nav>
            <div class="auth-links">
                <?php if ($currentUser): ?>
                    <a class="profile-link" href="profile.php" title="Mon profil" aria-label="Mon profil: <?= h($currentUser['name']) ?>">
                        <!-- simple user icon SVG -->
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.4" fill="none"></circle>
                            <path d="M4.75 20c0-3.6 3.9-6.5 7.25-6.5s7.25 2.9 7.25 6.5" stroke="currentColor" stroke-width="1.4" fill="none" stroke-linecap="round"></path>
                        </svg>
                    </a>
                    <a class="profile-name" href="profile.php"><?= h($currentUser['name']) ?></a>
                    <a class="btn btn-small" href="logout.php?redirect=<?= h($logoutRedirect) ?>">Se déconnecter</a>
                <?php else: ?>
                    <a class="text-link" href="login.php">Se connecter</a>
                    <a class="btn btn-small" href="signup.php">S'inscrire</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="hero hero-home">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Collection premium</p>
                <h1>Votre bibliothèque de jeux compressés, claire et rapide.</h1>
                <p>Parcourez les fiches, comparez les genres et sauvegardez vos favoris. Téléchargez après connexion pour garder vos liens sécurisés.</p>
                <div class="hero-actions">
                    <a class="btn" href="#catalogue">Explorer la bibliothèque</a>
                    <a class="text-link" href="signup.php">Créer un compte →</a>
                </div>
            </div>
            <div class="hero-card">
                <p>Accès visiteur illimité : fiches, infos techniques et captures.</p>
                <p><strong>Téléchargement</strong> disponible après connexion afin de sécuriser les liens uniques.</p>
            </div>
        </div>
    </section>

    <main class="container">
        <section class="filters">
            <form id="filterForm" method="get">
                <input type="text" name="search" placeholder="Rechercher un titre..." value="<?= h($filters['search']) ?>">

                <select name="genre">
                    <option value="all">Genre</option>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= h($genre) ?>" <?= $filters['genre'] === $genre ? 'selected' : '' ?>><?= h($genre) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="size">
                    <option value="all">Taille</option>
                    <?php foreach ($sizes as $size): ?>
                        <option value="<?= h($size) ?>" <?= $filters['size'] === $size ? 'selected' : '' ?>><?= h($size) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="year">
                    <option value="all">Année</option>
                    <?php foreach ($years as $year): ?>
                        <option value="<?= h((string) $year) ?>" <?= (string) $filters['year'] === (string) $year ? 'selected' : '' ?>><?= h((string) $year) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Filtrer</button>
            </form>
        </section>

        <section class="results" id="catalogue">
            <p class="result-count"><?= count($games) ?> jeu(x) trouvé(s)</p>
            <div id="gameList" class="card-grid">
                <?php foreach ($games as $game): ?>
                    <article class="game-card">
                        <img src="<?= h($game['cover_url']) ?>" alt="Couverture de <?= h($game['title']) ?>">
                        <div class="game-meta">
                            <span class="genre"><?= h($game['genre']) ?></span>
                            <span class="size"><?= h($game['file_size']) ?></span>
                            <span class="year"><?= h((string) $game['release_year']) ?></span>
                        </div>
                        <h3><?= h($game['title']) ?></h3>
                        <p><?= h(mb_strimwidth($game['description'], 0, 140, '...')) ?></p>
                        <?php $redirect = rawurlencode('game.php?id=' . $game['id']); ?>
                        <div class="card-actions">
                            <a class="btn btn-ghost" href="game.php?id=<?= h((string) $game['id']) ?>">Voir la fiche</a>
                            <?php if ($currentUser): ?>
                                <a class="btn" href="game.php?id=<?= h((string) $game['id']) ?>#telechargement">Télécharger</a>
                            <?php else: ?>
                                <a class="btn btn-outline require-auth" href="access.php?redirect=<?= h($redirect) ?>" data-redirect="<?= h('game.php?id=' . $game['id']) ?>">Télécharger</a>
                            <?php endif; ?>

                            <?php
                                $isFav = in_array((int) $game['id'], $favoriteIds, true);
                                $favClass = $isFav ? 'favorited' : '';
                            ?>
                            <button class="btn btn-outline favorite-btn <?= $favClass ?>" data-game-id="<?= h((string) $game['id']) ?>" aria-pressed="<?= $isFav ? 'true' : 'false' ?>"><?= $isFav ? '♥ Favori' : '♡ Ajouter' ?></button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <section class="experience" id="experience">
        <div class="container experience-grid">
            <article>
                <h3>Organisation fluide</h3>
                <p>Filtres instantanés par genre, taille de fichier et année. L’interface reste claire même avec des centaines de titres.</p>
            </article>
            <article>
                <h3>Fiches détaillées</h3>
                <p>Chaque jeu dispose d’une description complète, informations techniques et captures pour décider avant de télécharger.</p>
            </article>
            <article>
                <h3>Téléchargements sécurisés</h3>
                <p>Les liens sont proposés une fois connecté, ce qui évite le partage sauvage et protège les fichiers compressés.</p>
            </article>
        </div>
    </section>

    <!-- Modal removed from homepage to prevent automatic display. -->

    <footer>
        <p>© <?= date('Y') ?> Bibliothèque de Jeux Vidéo - Propulsé par PHP & MySQL</p>
    </footer>

    <script src="../assets/js/app.js"></script>
</body>
</html>

