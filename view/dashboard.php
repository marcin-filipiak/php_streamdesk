<?php
$cssVersion = (string)(is_file(__DIR__ . '/../assets/css/styles.css') ? filemtime(__DIR__ . '/../assets/css/styles.css') : time());
$jsVersion = (string)(is_file(__DIR__ . '/../assets/js/main.js') ? filemtime(__DIR__ . '/../assets/js/main.js') : time());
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

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
    <?php if (is_file(__DIR__ . '/../assets/img/logo.svg')): ?>
        <img src="<?= e(BASE_URL) ?>/assets/img/logo.svg" alt="Logo" width="30" height="30">
    <?php endif; ?>
    <?= e(NAVBAR_BRAND) ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Przełącz menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
        <?php foreach ($links as $title => $url): ?>
            <?php $safeLink = safe_url($url); ?>
            <?php if ($safeLink !== ''): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= e($safeLink) ?>" target="_blank" rel="noopener noreferrer"><?= e($title) ?></a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-2">

<?php if (empty($media)): ?>
    <div class="empty-state">
        Brak skonfigurowanych kategorii. Dodaj je w pliku <code>data.json</code>.
    </div>
<?php endif; ?>

<?php foreach ($media as $category => $catData): ?>
    <?php
        if (!is_array($catData)) {
            continue;
        }
        $items = isset($catData['items']) && is_array($catData['items']) ? $catData['items'] : [];
        $sourceUrl = safe_url($catData['source'] ?? '');
    ?>
    <h3 class="category-heading">
        <?php if ($sourceUrl !== ''): ?>
            <a href="<?= e($sourceUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($category) ?></a>
        <?php else: ?>
            <?= e($category) ?>
        <?php endif; ?>
    </h3>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4 mb-4">
        <?php foreach ($items as $item): ?>
            <?php
                if (!is_array($item)) {
                    continue;
                }
                $type = isset($item['type']) && is_string($item['type']) ? $item['type'] : '';
                $knownType = $pluginManager->has($type);
                $refresh = isset($item['refresh']) ? (int)$item['refresh'] : 0;
            ?>
            <div class="col">
                <div class="card h-100 media-card<?= $knownType ? '' : ' border-danger' ?>"<?php if ($refresh > 0): ?> data-refresh="<?= $refresh ?>"<?php endif; ?>>
                    <div class="ratio ratio-16x9 position-relative">
                        <?= $pluginManager->render($type, $item, (string)$category) ?>
                        <div class="card-img-overlay d-none">OFFLINE</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

</main>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/main.js?v=<?= e($jsVersion) ?>"></script>
</body>
</html>
