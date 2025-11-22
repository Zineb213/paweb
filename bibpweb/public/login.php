<?php

declare(strict_types=1);

use Bibpweb\Auth;
use Bibpweb\UserRepository;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/UserRepository.php';
require __DIR__ . '/../src/Auth.php';

Auth::start();

$repository = new UserRepository();
$errors = [];
$email = '';
$redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? 'index.php';

if (Auth::user()) {
    header('Location: ' . $redirect);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }

    if ($password === '') {
        $errors[] = 'Mot de passe requis.';
    }

    if (!$errors) {
        $user = $repository->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Identifiants incorrects.';
        } else {
            Auth::login($user);
            header('Location: ' . $redirect);
            exit;
        }
    }
}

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
    <title>Connexion - Bibliothèque de Jeux Vidéo</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="auth-page">
    <header class="site-header site-header--frosted">
        <div class="container nav-bar">
            <a class="brand" href="./">🎮 Bibliothèque</a>
            <nav class="site-nav">
                <a href="./#catalogue">Catalogue</a>
                <a href="./#experience">Expérience</a>
            </nav>
            <div class="auth-links">
                <span class="text-link">Pas encore membre ?</span>
                <a class="btn btn-small" href="signup.php?redirect=<?= h($redirect) ?>">Créer un compte</a>
            </div>
        </div>
    </header>

    <main class="auth-container">
        <section class="auth-card">
            <h1>Se connecter</h1>
            <p>Accédez à votre espace pour gérer votre bibliothèque.</p>

            <?php if ($errors): ?>
                <div class="error-message">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= h($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="post" action="">
                <input type="hidden" name="redirect" value="<?= h($redirect) ?>">
                <label>
                    Adresse e-mail
                    <input type="email" name="email" placeholder="vous@example.com" value="<?= h($email) ?>" required>
                </label>
                <label>
                    Mot de passe
                    <input type="password" name="password" placeholder="••••••••" required>
                </label>
                <div class="auth-actions">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        Se souvenir de moi
                    </label>
                    <a href="#" class="link">Mot de passe oublié ?</a>
                </div>
                <button type="submit" class="btn btn-block">Connexion</button>
            </form>
            <p class="switch">Pas encore de compte ? <a href="signup.php?redirect=<?= h($redirect) ?>" class="link">Créer un compte</a></p>
            <a class="link" href="<?= h($redirect) ?>">← Annuler et revenir</a>
        </section>
    </main>
</body>
</html>

