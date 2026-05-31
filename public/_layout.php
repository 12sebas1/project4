<?php
declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * @param callable():string $renderBody
 */
function render_page(string $title, callable $renderBody, bool $enableMermaid = false): void
{
    $body = $renderBody();
    ?>
    <!doctype html>
    <html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($title) ?></title>
        <style>
            :root { color-scheme: light; }
            body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 28px; line-height: 1.5; }
            .container { max-width: 1100px; margin: 0 auto; }
            .topbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
            .topbar a { color: #0b57d0; text-decoration: none; }
            .topbar a:hover { text-decoration: underline; }
            .card { border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; background: #fff; }
            pre { background: #0b1020; color: #e5e7eb; padding: 14px; border-radius: 12px; overflow: auto; }
            code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace; font-size: 0.95em; }
            h1 { margin: 0; font-size: 1.4rem; }
            h2 { margin-top: 0; }
            .muted { color: #4b5563; }
            .mermaid { border: 1px dashed #d1d5db; border-radius: 12px; padding: 10px; background: #fafafa; overflow-x: auto; }
        </style>
        <?php if ($enableMermaid): ?>
            <script type="module">
                import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.esm.min.mjs';
                mermaid.initialize({ startOnLoad: true, theme: 'default' });
            </script>
        <?php endif; ?>
    </head>
    <body>
    <div class="container">
        <div class="topbar">
            <a href="index.php">← Terug</a>
            <div class="muted"><?= h($title) ?></div>
        </div>
        <div class="card">
            <?= $body ?>
        </div>
    </div>
    </body>
    </html>
    <?php
}

