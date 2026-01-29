<?php

declare(strict_types=1);

use App\Core\Database;
use App\Utils\Slug;

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/Config/config.php';
$pdo = Database::pdo($config['db']);

$titles = [
    'Lorem ipsum dolor sit amet',
    'Consectetur adipiscing elit',
    'Sed do eiusmod tempor',
    'Incididunt ut labore et dolore',
    'Magna aliqua ut enim',
    'Minim veniam quis nostrud',
    'Exercitation ullamco laboris',
    'Nisi ut aliquip ex ea',
    'Commodo consequat duis aute',
    'Irure dolor in reprehenderit',
    'In voluptate velit esse',
    'Cillum dolore eu fugiat',
    'Nulla pariatur excepteur',
    'Sint occaecat cupidatat',
    'Non proident sunt in',
    'Culpa qui officia deserunt',
];

$descriptions = [
    'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.',
    'Nisi ut aliquip ex ea commodo consequat.',
    'Duis aute irure dolor in reprehenderit in voluptate velit esse.',
    'Cillum dolore eu fugiat nulla pariatur.',
    'Excepteur sint occaecat cupidatat non proident.',
    'Sunt in culpa qui officia deserunt mollit anim id est laborum.',
];

$bodies = [
    '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>',
    '<p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>',
    '<p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>',
    '<p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>',
];

$images = [
    'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1454165205744-3b78555e5572?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1200&q=80',
];

$categories = [
    [
        'name' => 'Category 1',
        'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    ],
    [
        'name' => 'Category 2',
        'description' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    ],
    [
        'name' => 'Category 3',
        'description' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.',
    ],
    [
        'name' => 'Category 4',
        'description' => 'Nisi ut aliquip ex ea commodo consequat.',
    ],
];

$posts = [];
$startDate = new DateTimeImmutable('2025-12-01 09:00:00');

for ($i = 0; $i < 40; $i++) {
    $title = $titles[$i % count($titles)];
    $description = $descriptions[$i % count($descriptions)];
    $body = $bodies[$i % count($bodies)];
    $image = $images[$i % count($images)];
    $publishedAt = $startDate->modify('+' . ($i * 2) . ' days')->format('Y-m-d H:i:s');

    $categoryIndex = $i % 4;
    $secondCategoryIndex = ($i + 1) % 4;

    $posts[] = [
        'title' => $title,
        'description' => $description,
        'body' => $body,
        'image' => $image,
        'published_at' => $publishedAt,
        'categories' => [
            $categories[$categoryIndex]['name'],
            $categories[$secondCategoryIndex]['name'],
        ],
    ];
}

$pdo->beginTransaction();
try {
    $categoryIds = [];
    foreach ($categories as $category) {
        $slug = Slug::make($category['name']);
        $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)');
        $stmt->execute([$category['name'], $slug, $category['description']]);
        $categoryIds[$category['name']] = (int) $pdo->lastInsertId();
    }

    $postStmt = $pdo->prepare('INSERT INTO posts (title, slug, description, body, image, views, published_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $pivotStmt = $pdo->prepare('INSERT INTO post_category (post_id, category_id) VALUES (?, ?)');

    $slugCounts = [];
    foreach ($posts as $post) {
        $baseSlug = Slug::make($post['title']);
        $slugCounts[$baseSlug] = ($slugCounts[$baseSlug] ?? 0) + 1;
        $slug = $slugCounts[$baseSlug] > 1 ? $baseSlug . '-' . $slugCounts[$baseSlug] : $baseSlug;
        $postStmt->execute([
            $post['title'],
            $slug,
            $post['description'],
            $post['body'],
            $post['image'],
            random_int(10, 300),
            $post['published_at'],
        ]);
        $postId = (int) $pdo->lastInsertId();

        foreach ($post['categories'] as $categoryName) {
            if (!isset($categoryIds[$categoryName])) {
                continue;
            }
            $pivotStmt->execute([$postId, $categoryIds[$categoryName]]);
        }
    }

    $pdo->commit();
    echo "Seed completed\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
