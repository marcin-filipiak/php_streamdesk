<?php
$cssVersion = (string)(is_file(__DIR__ . '/../assets/css/styles.css') ? filemtime(__DIR__ . '/../assets/css/styles.css') : time());
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="author" content="Marcin Filipiak">
    <meta name="application-name" content="StreamDesk">
    <meta name="repository" content="https://github.com/marcin-filipiak/php_streamdesk">
    <meta property="og:url" content="https://github.com/marcin-filipiak/php_streamdesk">
    <meta name="theme-color" content="#2563eb">
    <title>Editor – <?= e(SITE_TITLE) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>/assets/css/styles.css?v=<?= e($cssVersion) ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

<?php if (!$logged): ?>
    <div class="login-wrap">
        <div class="login-card">
            <div class="text-center mb-4">
                <div class="login-badge">SD</div>
                <h3 class="mb-1 fw-bold">Logowanie</h3>
                <p class="text-muted small mb-0">Dostęp do edytora konfiguracji StreamDesk</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="index.php?op=editor">
                <div class="mb-3">
                    <label class="form-label" for="editor-password">Hasło</label>
                    <input type="password" id="editor-password" name="password" class="form-control" autocomplete="current-password" autofocus>
                </div>
                <button class="btn btn-primary w-100">Zaloguj</button>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h3 class="mb-1 fw-bold">Edycja źródeł danych</h3>
            <p class="text-muted small mb-0">Edytuj plik <code>data.json</code> i zapisz zmiany.</p>
        </div>
        <a class="btn btn-outline-secondary btn-sm" href="index.php?op=index">Podgląd strony</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="editor-panel">
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" action="index.php?op=editor&amp;action=save">
                    <textarea name="json" class="form-control editor-textarea" rows="25" spellcheck="false"><?= e($jsonContent) ?></textarea>
                    <div class="editor-actions">
                        <button class="btn btn-success">Zapisz</button>
                        <a class="btn btn-outline-warning" href="index.php?op=editor&amp;action=logout">Wyloguj</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="editor-panel h-100">
                <h5 class="mb-3">Dostępne pluginy</h5>
                <?php $i = 0; $total = count($plugins); ?>
                <?php foreach ($plugins as $p): ?>
                    <div class="mb-3">
                        <h6 class="fw-bold"><?= e($p['name']) ?> <span class="badge bg-secondary"><?= e($p['type']) ?></span></h6>
                        <p class="mb-1 small"><?= e($p['description']) ?></p>
                        <p class="mb-1 small text-muted">Użycie: <?= e($p['usage']) ?></p>
                        <code class="small d-block text-break"><?= e($p['example']) ?></code>
                    </div>
                    <?php if (++$i < $total): ?><hr><?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
