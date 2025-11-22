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
$data = [
    'name' => trim((string) ($_POST['name'] ?? '')),
    'email' => trim((string) ($_POST['email'] ?? '')),
];
$redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? 'index.php';

if (Auth::user()) {
    header('Location: ' . $redirect);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($data['name'] === '' || mb_strlen($data['name']) < 2) {
        $errors[] = 'Le nom doit contenir au moins 2 caractères.';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    } elseif ($repository->findByEmail($data['email'])) {
        $errors[] = 'Un compte existe déjà avec cette adresse.';
    }

    if (mb_strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($password !== $confirmation) {
        $errors[] = 'La confirmation ne correspond pas.';
    }

    if (!$errors) {
        $userId = $repository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
        ]);

        $user = $repository->findById($userId);

        if ($user) {
            Auth::login($user);
            header('Location: ' . $redirect);
            exit;
        }

        $errors[] = 'Impossible de créer le compte. Veuillez réessayer.';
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
    <title>Inscription - Bibliothèque de Jeux Vidéo</title>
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
                <span class="text-link">Déjà inscrit ?</span>
                <a class="btn btn-small" href="login.php?redirect=<?= h($redirect) ?>">Se connecter</a>
            </div>
        </div>
    </header>

    <main class="auth-container">
        <section class="auth-card">
            <h1>Créer un compte</h1>
            <p>Enregistrez-vous pour sauvegarder vos jeux favoris et vos filtres.</p>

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
                    Nom complet
                    <input type="text" name="name" placeholder="Sora Joueur" value="<?= h($data['name']) ?>" required>
                </label>
                <label>
                    Adresse e-mail
                    <input type="email" name="email" placeholder="vous@example.com" value="<?= h($data['email']) ?>" required>
                </label>
                <label>
                    Mot de passe
                    <input type="password" name="password" placeholder="••••••••" required>
                </label>
                <label>
                    Confirmer le mot de passe
                    <input type="password" name="password_confirmation" placeholder="••••••••" required>
                </label>
                <button type="submit" class="btn btn-block">Créer un compte</button>
            </form>
            <p class="switch">Déjà membre ? <a href="login.php?redirect=<?= h($redirect) ?>" class="link">Se connecter</a></p>
            <a class="link" href="<?= h($redirect) ?>">← Annuler et revenir</a>
        </section>
    </main>
</body>
</html>

