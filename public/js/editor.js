require.config({
    paths: {
        'vs': 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.20.0/min/vs'
    }
});

require(['vs/editor/editor.main'], function() {
    const editor = monaco.editor.create(
        document.getElementById('editor-container'),
        {
            value: '',
            language: 'markdown',
            automaticLayout: true
        }
    );

    const button = document.getElementById("preview-button");
    const preview = document.getElementById("preview-container");

    button.addEventListener("click", async function() {
        const markdown = editor.getValue();
        
        // 送信用データの準備
        const formData = new FormData();
        formData.append("markdown", markdown);

        try {
            // HTTPリクエスト
            const response = await fetch("preview.php", {
                method: "POST",
                body: formData
            });

            if (!response.ok) {
                throw new Error(await response.text());
            }

            const html = await response.text();
            preview.srcdoc = html;
        } catch (error) {
            console.error(error.message);
        }

    });

    const input = document.getElementById("markdown");
    const form = document.getElementById("download-form");

    form.addEventListener("submit", function() {
        const markdown = editor.getValue();
        input.value = markdown;
    });
});