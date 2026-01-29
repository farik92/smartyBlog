<?php

declare(strict_types=1);

namespace App\View;

use Smarty;

final class SmartyFactory
{
    public static function make(array $config): Smarty
    {
        $smarty = new Smarty();
        $smarty->setTemplateDir($config['templates_dir']);
        $smarty->setCompileDir($config['compile_dir']);
        $smarty->escape_html = false;

        return $smarty;
    }
}
