<?php

declare(strict_types=1);

namespace App\Utils;

final class Pagination
{
    public static function meta(int $total, int $perPage, int $page): array
    {
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $pages));
        $offset = ($page - 1) * $perPage;

        return [
            'total' => $total,
            'per_page' => $perPage,
            'page' => $page,
            'pages' => $pages,
            'offset' => $offset,
        ];
    }
}
