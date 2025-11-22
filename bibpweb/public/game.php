<?php

declare(strict_types=1);

use Bibpweb\Auth;
use Bibpweb\GameRepository;
use RuntimeException;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/GameRepository.php';
require __DIR__ . '/../src/Auth.php';

Auth::start();
$currentUser = Auth::user();
$logoutRedirect = rawurlencode($_SERVER['REQUEST_URI'] ?? 'game.php');

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$game = null;
$error = null;

try {
    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        throw new RuntimeException('Identifiant de jeu invalide.');
    }

    $repository = new GameRepository();
    $game = $repository->findOne($id);
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $game ? h($game['title']) . ' - ' : '' ?>Bibliothèque de Jeux Vidéo</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="./">🎮 Bibliothèque</a>
            <nav class="site-nav">
                <a href="./#catalogue">Catalogue</a>
                <a href="./#experience">Expérience</a>
            </nav>
            <div class="auth-links">
                <?php if ($currentUser): ?>
                    <span class="text-link">Bonjour <?= h($currentUser['name']) ?></span>
                    <a class="btn btn-small" href="logout.php?redirect=<?= h($logoutRedirect) ?>">Se déconnecter</a>
                <?php else: ?>
                    <a class="text-link" href="login.php">Se connecter</a>
                    <a class="btn btn-small" href="signup.php">S'inscrire</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="hero hero-detail">
        <div class="container">
            <h1><?= $game ? h($game['title']) : 'Jeu introuvable' ?></h1>
            <p><?= $game ? 'Fiche détaillée et téléchargement' : h($error ?? '') ?></p>
            <a class="btn btn-secondary" href="./">← Retour à la bibliothèque</a>
        </div>
    </section>

    <main class="container detail-page">
        <?php if ($game): ?>
            <div class="detail-grid">
                <div class="detail-image">
                    <img src="<?= h($game['cover_url']) ?>" alt="Couverture de <?= h($game['title']) ?>">
                </div>
                <div class="detail-content">
                    <span class="badge"><?= h($game['genre']) ?></span>
                    <span class="badge"><?= h($game['file_size']) ?></span>
                    <span class="badge"><?= h((string) $game['release_year']) ?></span>

                    <p><?= nl2br(h($game['description'])) ?></p>

                    <ul class="specs">
                        <li><strong>Taille du fichier :</strong> <?= h($game['file_size']) ?></li>
                        <li><strong>Plateforme :</strong> <?= h($game['platform']) ?></li>
                        <li><strong>Développeur :</strong> <?= h($game['developer']) ?></li>
                        <li><strong>Éditeur :</strong> <?= h($game['publisher']) ?></li>
                    </ul>

                    <?php $redirect = rawurlencode('game.php?id=' . $game['id']); ?>
                    <?php if ($currentUser): ?>
                        <div class="download-gate" id="telechargement">
                            <p>Merci d'être connecté(e). Votre téléchargement démarre dès que vous cliquez ci-dessous.</p>
                            <div class="download-actions">
                                <a class="btn" href="<?= h($game['download_url']) ?>" target="_blank" rel="noopener">Télécharger maintenant</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="download-gate" id="telechargement">
                            <p>Connectez-vous ou créez un compte pour obtenir le lien sécurisé de téléchargement.</p>
                            <div class="download-actions">
                                <a class="btn" href="login.php?redirect=<?= h($redirect) ?>">Se connecter</a>
                                <a class="btn btn-outline" href="signup.php?redirect=<?= h($redirect) ?>">S'inscrire</a>
                            </div>
                            <p class="download-note">Pas prêt ? Vous pouvez continuer à parcourir les fiches en tant que visiteur.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="error-message">
                <p><?= h($error ?? 'Une erreur est survenue.') ?></p>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>© <?= date('Y') ?> Bibliothèque de Jeux Vidéo</p>
    </footer>
</body>
</html>

