<?php

declare(strict_types=1);

namespace App\Utils;

final class Sanitizer
{
    private const ALLOWED_TAGS = '<p><br><b><strong><i><em><ul><ol><li><a><img><blockquote><h2><h3>';

    public static function html(string $input): string
    {
        $stripped = strip_tags($input, self::ALLOWED_TAGS);

        $stripped = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $stripped) ?? '';
        $stripped = preg_replace('/\sstyle\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $stripped) ?? '';

        $stripped = preg_replace_callback('/<(a|img)\s+[^>]*(href|src)\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))[^>]*>/i', function ($matches) {
            $tag = strtolower($matches[1]);
            $attr = strtolower($matches[2]);
            $url = $matches[4] ?: ($matches[5] ?: $matches[6]);

            if (!self::isSafeUrl($url)) {
                return $tag === 'a' ? '<a>' : '<img>';
            }

            $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            return sprintf('<%s %s="%s">', $tag, $attr, $safeUrl);
        }, $stripped) ?? '';

        return $stripped;
    }

    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/')) {
            return true;
        }

        return (bool) preg_match('/^https?:\/\//i', $url);
    }
}
