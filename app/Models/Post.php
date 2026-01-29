<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Post
{
    public static function findBySlug(PDO $pdo, string $slug): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM posts WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function categories(PDO $pdo, int $postId): array
    {
        $stmt = $pdo->prepare(
            'SELECT c.* FROM categories c
             INNER JOIN post_category pc ON pc.category_id = c.id
             WHERE pc.post_id = ?
             ORDER BY c.name'
        );
        $stmt->execute([$postId]);

        return $stmt->fetchAll();
    }

    public static function incrementViews(PDO $pdo, int $postId): void
    {
        $stmt = $pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?');
        $stmt->execute([$postId]);
    }

    public static function related(PDO $pdo, int $postId, array $categoryIds, int $limit): array
    {
        if ($categoryIds === []) {
            return [];
        }

        $in = implode(',', array_fill(0, count($categoryIds), '?'));
        $sql = "SELECT DISTINCT p.* FROM posts p
                INNER JOIN post_category pc ON pc.post_id = p.id
                WHERE pc.category_id IN ({$in}) AND p.id <> ?
                ORDER BY p.published_at DESC
                LIMIT ?";

        $stmt = $pdo->prepare($sql);
        $i = 1;
        foreach ($categoryIds as $id) {
            $stmt->bindValue($i++, (int) $id, PDO::PARAM_INT);
        }
        $stmt->bindValue($i++, $postId, PDO::PARAM_INT);
        $stmt->bindValue($i, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function countAll(PDO $pdo): int
    {
        return (int) $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
    }

    public static function all(PDO $pdo, string $sort, int $limit, int $offset): array
    {
        $orderBy = $sort === 'views' ? 'views DESC' : 'published_at DESC';
        $stmt = $pdo->prepare("SELECT * FROM posts ORDER BY {$orderBy} LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
