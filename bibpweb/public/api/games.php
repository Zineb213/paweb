<?php

declare(strict_types=1);

use Bibpweb\GameRepository;

require __DIR__ . '/../../src/Database.php';
require __DIR__ . '/../../src/GameRepository.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $repository = new GameRepository();

    $filters = [
        'search' => filter_input(INPUT_GET, 'search', FILTER_SANITIZE_SPECIAL_CHARS) ?: null,
        'genre' => filter_input(INPUT_GET, 'genre', FILTER_SANITIZE_SPECIAL_CHARS) ?: null,
        'size' => filter_input(INPUT_GET, 'size', FILTER_SANITIZE_SPECIAL_CHARS) ?: null,
        'year' => filter_input(INPUT_GET, 'year', FILTER_SANITIZE_SPECIAL_CHARS) ?: null,
    ];

    $games = $repository->findAll($filters);

    echo json_encode([
        'status' => 'success',
        'count' => count($games),
        'data' => $games,
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
    ]);
}

