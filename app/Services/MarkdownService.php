<?php

namespace App\Services;

use Illuminate\Support\Str;

class MarkdownService
{
    public function safe(string $text): string
    {
        return Str::markdown($text, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
