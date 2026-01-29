<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Post;
use App\Utils\Pagination;
use Smarty;
use PDO;

final class PostsController
{
    public function __construct(private PDO $pdo, private Smarty $smarty, private array $config)
    {
    }

    public function index(string $sort, int $page): void
    {
        $sort = $sort === 'views' ? 'views' : 'date';
        $total = Post::countAll($this->pdo);
        $meta = Pagination::meta($total, $this->config['per_page'], $page);
        $posts = Post::all($this->pdo, $sort, $meta['per_page'], $meta['offset']);

        $this->smarty->assign('posts', $posts);
        $this->smarty->assign('sort', $sort);
        $this->smarty->assign('pagination', $meta);
        $this->smarty->display('posts.tpl');
    }
}
