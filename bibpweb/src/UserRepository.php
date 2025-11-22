<?php

declare(strict_types=1);

namespace Bibpweb;

use PDO;
use PDOException;

final class UserRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    /**
     * Retourne la liste des jeux favoris pour un utilisateur
     * @return array<int, array>
     */
    public function getFavoritesByUserId(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT g.* FROM games g
             INNER JOIN favorites f ON f.game_id = g.id
             WHERE f.user_id = :user_id
             ORDER BY f.created_at DESC'
        );

        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function isFavorite(int $userId, int $gameId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM favorites WHERE user_id = :user_id AND game_id = :game_id LIMIT 1');
        $stmt->execute([':user_id' => $userId, ':game_id' => $gameId]);
        return (bool) $stmt->fetchColumn();
    }

    public function addFavorite(int $userId, int $gameId): void
    {
        $stmt = $this->db->prepare('INSERT IGNORE INTO favorites (user_id, game_id) VALUES (:user_id, :game_id)');
        $stmt->execute([':user_id' => $userId, ':game_id' => $gameId]);
    }

    public function removeFavorite(int $userId, int $gameId): void
    {
        $stmt = $this->db->prepare('DELETE FROM favorites WHERE user_id = :user_id AND game_id = :game_id');
        $stmt->execute([':user_id' => $userId, ':game_id' => $gameId]);
    }

    /**
     * @param array{name: string, email: string, password_hash: string} $data
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
        );

        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password_hash' => $data['password_hash'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}

