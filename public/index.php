<?php
declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$pages = [
    'Technisch ontwerp' => 'technisch-ontwerp.php',
    'ERD' => 'erd.php',
    'Flowchart (kortingscode/checkout)' => 'flowchart.php',
];
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chef’s Choice — Sprint 2 Docs</title>
    <style>
        :root { color-scheme: light; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 40px; line-height: 1.5; }
        .container { max-width: 900px; margin: 0 auto; }
        ul { padding-left: 20px; }
        a { color: #0b57d0; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .card { border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; }
        .muted { color: #4b5563; }
    </style>
</head>
<body>
<div class="container">
    <h1>Chef’s Choice — Sprint 2</h1>
    <p class="muted">Technisch ontwerp, ERD en flowchart in PHP (HTML weergave).</p>

    <div class="card">
        <h2>Documenten</h2>
        <ul>
            <?php foreach ($pages as $label => $file): ?>
                <li><a href="<?= h($file) ?>"><?= h($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
</body>
</html>

