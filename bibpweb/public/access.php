<?php

declare(strict_types=1);

use Bibpweb\Auth;

require __DIR__ . '/../src/Auth.php';

Auth::start();

$redirect = $_GET['redirect'] ?? 'index.php';
$redirect = urldecode($redirect);

if (!preg_match('/^[a-zA-Z0-9\/\?\=\-\._]+$/', $redirect)) {
    $redirect = 'index.php';
}

if (Auth::user()) {
    header('Location: ' . $redirect);
    exit;
}

$redirectParam = rawurlencode($redirect);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisissez un mode d'accès - Bibliothèque de Jeux Vidéo</title>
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
                <a class="text-link" href="login.php">Se connecter</a>
                <a class="btn btn-small" href="signup.php">S'inscrire</a>
            </div>
        </div>
    </header>

    <main class="container auth-gate">
        <section class="auth-card">
            <p class="eyebrow">Téléchargement sécurisé</p>
            <h1>Choisissez comment continuer</h1>
            <p>Pour accéder au lien compressé, connectez-vous ou créez un compte. Une fois l'étape terminée, vous serez redirigé automatiquement vers la fiche du jeu.</p>
            <div class="download-actions">
                <a class="btn" href="login.php?redirect=<?= h($redirectParam) ?>">Se connecter</a>
                <a class="btn btn-outline" href="signup.php?redirect=<?= h($redirectParam) ?>">S'inscrire</a>
            </div>
            <p class="download-note">Pas prêt ? <a class="link" href="<?= h($redirect) ?>">Retourner à la fiche</a> ou <a class="link" href="./">continuer votre visite</a>.</p>
        </section>
    </main>

    <footer>
        <p>© <?= date('Y') ?> Bibliothèque de Jeux Vidéo</p>
    </footer>
</body>
</html>

