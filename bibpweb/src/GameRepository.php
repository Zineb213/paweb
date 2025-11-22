<?php

declare(strict_types=1);

namespace Bibpweb;

use PDO;
use RuntimeException;

final class GameRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    /**
     * @param array{
     *     search?: string|null,
     *     genre?: string|null,
     *     size?: string|null,
     *     year?: string|null
     * } $filters
     */
    public function findAll(array $filters = []): array
    {
        $sql = 'SELECT * FROM games WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND title LIKE :search';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['genre']) && $filters['genre'] !== 'all') {
            $sql .= ' AND genre = :genre';
            $params[':genre'] = $filters['genre'];
        }

        if (!empty($filters['size']) && $filters['size'] !== 'all') {
            $sql .= ' AND file_size = :size';
            $params[':size'] = $filters['size'];
        }

        if (!empty($filters['year']) && $filters['year'] !== 'all') {
            $sql .= ' AND release_year = :year';
            $params[':year'] = (int) $filters['year'];
        }

        $sql .= ' ORDER BY release_year DESC, title ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findOne(int $id): array
    {
        $stmt = $this->db->prepare('SELECT * FROM games WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $game = $stmt->fetch();

        if (!$game) {
            throw new RuntimeException('Jeu introuvable.');
        }

        return $game;
    }
}

