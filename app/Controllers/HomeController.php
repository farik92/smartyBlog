<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use Smarty;
use PDO;

final class HomeController
{
    public function __construct(private PDO $pdo, private Smarty $smarty)
    {
    }

    public function index(): void
    {
        $categories = Category::allWithPosts($this->pdo);

        $categoryBlocks = [];
        foreach ($categories as $category) {
            $posts = Category::latestPosts($this->pdo, (int) $category['id'], 3);
            $categoryBlocks[] = [
                'category' => $category,
                'posts' => $posts,
            ];
        }

        $this->smarty->assign('categoryBlocks', $categoryBlocks);
        $this->smarty->display('home.tpl');
    }
}
