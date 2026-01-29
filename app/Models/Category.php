<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Category
{
    public static function allWithPosts(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT c.* FROM categories c WHERE EXISTS (SELECT 1 FROM post_category pc WHERE pc.category_id = c.id) ORDER BY c.name');
        return $stmt->fetchAll();
    }

    public static function findBySlug(PDO $pdo, string $slug): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function latestPosts(PDO $pdo, int $categoryId, int $limit): array
    {
        $stmt = $pdo->prepare(
            'SELECT p.* FROM posts p
             INNER JOIN post_category pc ON pc.post_id = p.id
             WHERE pc.category_id = ?
             ORDER BY p.published_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function postsCount(PDO $pdo, int $categoryId): int
    {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM posts p
             INNER JOIN post_category pc ON pc.post_id = p.id
             WHERE pc.category_id = ?'
        );
        $stmt->execute([$categoryId]);

        return (int) $stmt->fetchColumn();
    }

    public static function posts(PDO $pdo, int $categoryId, string $sort, int $limit, int $offset): array
    {
        $orderBy = $sort === 'views' ? 'p.views DESC' : 'p.published_at DESC';
        $stmt = $pdo->prepare(
            "SELECT p.* FROM posts p
             INNER JOIN post_category pc ON pc.post_id = p.id
             WHERE pc.category_id = ?
             ORDER BY {$orderBy}
             LIMIT ? OFFSET ?"
        );
        $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
