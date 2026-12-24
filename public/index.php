<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Markdown to HTML</title>
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <h1>Markdown to HTML</h1>

        <div class="container">
            <div class="editor">
                <h2>Markdown Editor</h2>
                <div id="editor-container">

                </div>
            </div>

            <div class="preview">
                <h2>HTML Preview</h2>
                <iframe id="preview-container" sandbox>

                </iframe>
            </div>
        </div>

        <div class="actions">
            <!-- JavaScriptで変換済みHTMLを取得し、プレビュー領域を更新 -->
            <button type="button" id="preview-button">Preview</button>

            <!-- ダウンロード機能はブラウザが提供するのでformを利用 -->
            <form action="download.php" method="POST" id="download-form">
                <input type="hidden" name="markdown" id="markdown">
                <button type="submit">Download</button>
            </form>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.20.0/min/vs/loader.min.js"></script>
        <script src="js/editor.js"></script>
    </body>
</html>