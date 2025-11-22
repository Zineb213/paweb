<?php

declare(strict_types=1);

use Bibpweb\Auth;
use Bibpweb\UserRepository;

require __DIR__ . '/../../src/Database.php';
require __DIR__ . '/../../src/Auth.php';
require __DIR__ . '/../../src/UserRepository.php';

Auth::start();
header('Content-Type: application/json; charset=utf-8');

$user = Auth::user();
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = [];
if ($method === 'POST') {
    $input = $_POST + (array) json_decode(file_get_contents('php://input'), true);
}

$action = $input['action'] ?? null;
$gameId = isset($input['game_id']) ? (int) $input['game_id'] : null;

if (!$action || !$gameId) {
    http_response_code(400);
    echo json_encode(['error' => 'Paramètres manquants']);
    exit;
}

$repo = new UserRepository();
$userId = (int) $user['id'];

try {
    if ($action === 'toggle') {
        if ($repo->isFavorite($userId, $gameId)) {
            $repo->removeFavorite($userId, $gameId);
            echo json_encode(['status' => 'removed', 'game_id' => $gameId]);
            exit;
        }

        $repo->addFavorite($userId, $gameId);
        echo json_encode(['status' => 'added', 'game_id' => $gameId]);
        exit;
    }

    if ($action === 'add') {
        $repo->addFavorite($userId, $gameId);
        echo json_encode(['status' => 'added', 'game_id' => $gameId]);
        exit;
    }

    if ($action === 'remove') {
        $repo->removeFavorite($userId, $gameId);
        echo json_encode(['status' => 'removed', 'game_id' => $gameId]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['error' => 'Action non supportée']);
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}
