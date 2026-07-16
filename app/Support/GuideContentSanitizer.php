<?php

namespace App\Support;

class GuideContentSanitizer
{
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><ul><ol><li><h2><h3><blockquote><pre><code>';

    public function clean(string $content): string
    {
        $content = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $content) ?? '';
        $content = strip_tags($content, self::ALLOWED_TAGS);

        return preg_replace('/<([a-z0-9]+)(?:\s[^>]*)?>/i', '<$1>', $content) ?? '';
    }
}
