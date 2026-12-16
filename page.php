<?php require_once 'app/page_pre.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($title); ?></title>
<meta property="og:title" content="<?php echo h($title); ?>">
<meta name="description" content="<?php echo h($metaDesc); ?>">
<link rel="canonical" href="<?php echo h($canonical); ?>">
<link rel="image_src" href="<?php echo h($imageSrc); ?>">
<?php include 'head.php'; ?>
</head>

<body>
<?php include 'header.php'; ?>
<main class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span>
        <a href="<?= h($moreHref) ?>"><?= h($moreTitle) ?></a>
    </nav>
    <article class="content">
        <button class="sheet" type="button" aria-label="Enlarge drawing" aria-haspopup="dialog">
            <img class="page" src="<?= h($imageSrc) ?>" alt="<?= h(makeImageAlt($page['id'])) ?>" fetchpriority="high">
        </button>
        <section class="description">
            <h1><?= h($h1) ?></h1>
            <p><?= h($desc) ?></p>
            <div class="actions">
                <button class="action print" type="button">Print</button>
                <a class="action download" href="<?= h($imageSrc) ?>" download>Download</a>
                <a class="action save" href="https://www.pinterest.com/pin/create/button/?url=<?= rawurlencode($canonical) ?>&amp;description=<?= rawurlencode($metaDesc) ?>" target="_blank" rel="noopener">Save to Pinterest</a>
            </div>
            <a class="more" href="<?= h($moreHref) ?>">More <?= h($moreTitle) ?></a>
        </section>
    </article>
    <nav class="pagination" aria-label="Browse this category">
        <?php if ($prevUrl): ?>
        <a class="tag" rel="prev" href="<?= h($prevUrl) ?>">Previous</a>
        <?php endif; ?>
        <span><?= number_format($pageIndex + 1) ?> of <?= number_format(count($pages)) ?></span>
        <?php if ($nextUrl): ?>
        <a class="tag" rel="next" href="<?= h($nextUrl) ?>">Next</a>
        <?php endif; ?>
    </nav>
    <?php if ($currentCluster): ?>
        <?php related_categories($currentCluster, $cid, 'Explore ' . $currentCluster[0]['name'] . ' Coloring Pages'); ?>
    <?php endif; ?>
    <?php if ($similar): ?>
    <aside>
        <h2>Similar <a href="<?= h($moreHref) ?>"><?= h($moreTitle) ?></a></h2>
        <div class="grid catalog">
            <?php foreach ($similar as $item) drawing_card($item, $cid); ?>
        </div>
    </aside>
    <?php endif; ?>
</main>
<dialog class="viewer" aria-label="Enlarged drawing">
    <button type="button" aria-label="Close drawing" autofocus></button>
</dialog>
<?php include 'footer.php'; ?>
</body>
</html>
