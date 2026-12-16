<?php
$fallbackJs = e(addslashes(DEFAULT_OFFLINE));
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
    <title><?= e(SITE_TITLE) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>/assets/css/styles.css?v=<?= e($cssVersion) ?>" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-4">

    <div class="d-flex align-items-center mb-3">
        <a href="index.php?op=index" class="btn btn-outline-secondary btn-sm">← Powrót</a>
    </div>

    <div class="image-viewer">
        <img src="<?= e($imageUrl) ?>"
             class="img-fluid"
             alt="obraz"
             onerror="this.onerror=null;this.src='<?= $fallbackJs ?>';">
    </div>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
