<?php

declare(strict_types=1);

use Bibpweb\Auth;
use Bibpweb\UserRepository;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Auth.php';
require __DIR__ . '/../src/UserRepository.php';

Auth::start();
$user = Auth::user();
if (!$user) {
    header('Location: login.php?redirect=' . rawurlencode('profile.php'));
    exit;
}

$repo = new UserRepository();
$fullUser = $repo->findById((int) $user['id']);
$favorites = $repo->getFavoritesByUserId((int) $user['id']);

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Profil - <?= h($fullUser['name'] ?? $user['name']) ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body data-authenticated="true">
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="./">🎮 Bibliothèque</a>
            <nav class="site-nav">
                <a href="index.php">Catalogue</a>
            </nav>
            <div class="auth-links">
                <a class="profile-link" href="profile.php" title="Mon profil" aria-label="Mon profil: <?= h($fullUser['name']) ?>">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.4" fill="none"></circle>
                        <path d="M4.75 20c0-3.6 3.9-6.5 7.25-6.5s7.25 2.9 7.25 6.5" stroke="currentColor" stroke-width="1.4" fill="none" stroke-linecap="round"></path>
                    </svg>
                </a>
                <a class="profile-name" href="profile.php"><?= h($fullUser['name']) ?></a>
                <a class="btn btn-small" href="logout.php">Se déconnecter</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="auth-card" style="margin:2rem 0;">
            <h1>Profil</h1>
            <p><strong>Nom:</strong> <?= h($fullUser['name']) ?></p>
            <p><strong>Email:</strong> <?= h($fullUser['email']) ?></p>
            <p><strong>Inscrit le:</strong> <?= h((string) $fullUser['created_at']) ?></p>
        </section>

        <section class="auth-card" style="margin:2rem 0;">
            <h2>Favoris (<?= count($favorites) ?>)</h2>
            <?php if (empty($favorites)): ?>
                <p>Vous n'avez pas encore de favoris. Ajoutez des jeux pour les retrouver ici.</p>
            <?php else: ?>
                <div class="card-grid">
                    <?php foreach ($favorites as $game): ?>
                        <article class="game-card">
                            <img src="<?= h($game['cover_url']) ?>" alt="<?= h($game['title']) ?>">
                            <div class="game-meta">
                                <span class="genre"><?= h($game['genre']) ?></span>
                                <span class="size"><?= h($game['file_size']) ?></span>
                                <span class="year"><?= h((string) $game['release_year']) ?></span>
                            </div>
                            <h3><?= h($game['title']) ?></h3>
                            <p><?= h(mb_strimwidth($game['description'], 0, 140, '...')) ?></p>
                            <div class="card-actions">
                                <a class="btn btn-ghost" href="game.php?id=<?= h((string) $game['id']) ?>">Voir la fiche</a>
                                <a class="btn" href="game.php?id=<?= h((string) $game['id']) ?>#telechargement">Télécharger</a>
                                <button class="btn btn-outline favorite-btn favorited" data-game-id="<?= h((string) $game['id']) ?>">♥ Favori</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script src="../assets/js/app.js"></script>
</body>
</html>
