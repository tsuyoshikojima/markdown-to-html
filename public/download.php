<?php

declare(strict_types=1);

use function App\convertMarkdownToHtml;

require_once __DIR__ . "/../vendor/autoload.php";

const MAX_MARKDOWN_SIZE = 100 * 1024;

// curlやブラウザからのPOST以外のメソッドを拒否
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

$markdown = $_POST['markdown'] ?? null;

if (!is_string($markdown)) {
    http_response_code(400);
    exit('Markdown must be a string.');
}

if (strlen($markdown) > MAX_MARKDOWN_SIZE) {
    http_response_code(413);
    exit('Markdown size is too large.');
}

$html = convertMarkdownToHtml($markdown);

header('Content-Type: text/html; charset=UTF-8');
header('Content-Disposition: attachment; filename="converted.html"');

$title = 'Markdown to HTML';

$content = <<<HTML
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>{$title}</title>
    </head>
    <body>
        {$html}
    </body>
</html>
HTML;

echo $content;