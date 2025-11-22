<?php

declare(strict_types=1);

use Bibpweb\Auth;

require __DIR__ . '/../src/Auth.php';

Auth::start();
Auth::logout();

$redirect = $_GET['redirect'] ?? 'index.php';
header('Location: ' . $redirect);
exit;

