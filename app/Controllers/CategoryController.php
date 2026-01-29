<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Utils\Pagination;
use Smarty;
use PDO;

final class CategoryController
{
    public function __construct(private PDO $pdo, private Smarty $smarty, private array $config)
    {
    }

    public function show(string $slug, string $sort, int $page): void
    {
        $category = Category::findBySlug($this->pdo, $slug);
        if (!$category) {
            http_response_code(404);
            $this->smarty->display('404.tpl');
            return;
        }

        $sort = $sort === 'views' ? 'views' : 'date';
        $total = Category::postsCount($this->pdo, (int) $category['id']);
        $meta = Pagination::meta($total, $this->config['per_page'], $page);
        $posts = Category::posts($this->pdo, (int) $category['id'], $sort, $meta['per_page'], $meta['offset']);

        $this->smarty->assign('category', $category);
        $this->smarty->assign('posts', $posts);
        $this->smarty->assign('sort', $sort);
        $this->smarty->assign('pagination', $meta);
        $this->smarty->display('category.tpl');
    }
}
