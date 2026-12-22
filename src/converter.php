<?php

declare(strict_types=1);

namespace App;

use Parsedown;

function convertMarkdownToHtml(string $markdown): string
{
    $parsedown = new Parsedown();
    $parsedown->setSafeMode(true);

    return $parsedown->text($markdown);
}