<?php require_once 'app/index_pre.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($title); ?></title>
<meta name="description" content="<?php echo h($metaDesc); ?>">
<link rel="canonical" href="<?php echo h($canonical); ?>">
<?php include 'head.php'; ?>
</head>

<body>
<?php include 'header.php'; ?>
<main class="wrap">
<?php if ($hasC): ?>
    <nav class="crumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span><span><?= h($cat['name']) ?></span>
    </nav>
    <section class="intro">
        <h1><?= h($h1) ?></h1>
        <p id="collection-info"><?= $desc ?></p>
        <button class="read-more" type="button" aria-controls="collection-info" aria-expanded="false" hidden>Read more</button>
    </section>
    <?php if ($currentCluster): ?>
        <?php related_categories($currentCluster, $cid, 'Related ' . $currentCluster[0]['name'] . ' Coloring Pages'); ?>
    <?php endif; ?>
    <section class="grid catalog" aria-label="<?= h($h1) ?>">
        <?php foreach ($gridItems as $i => $item) drawing_card($item, $item['category'], $i >= 6); ?>
    </section>
    <?php if ($pager['total_pages'] > 1): ?>
    <nav class="pagination" aria-label="More coloring pages">
        <?php if ($pager['has_prev']): ?>
        <a class="tag" rel="prev" href="<?= h($prevUrl) ?>">Previous</a>
        <?php endif; ?>
        <span>Page <?= $pageNum ?> of <?= $pager['total_pages'] ?></span>
        <?php if ($pager['has_next']): ?>
        <a class="tag" rel="next" href="<?= h($nextUrl) ?>">Next</a>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
<?php else: ?>
    <section class="hero">
        <div class="hero-copy">
            <h1><?= preg_replace(['/^([\d,]+) /', '/Coloring Pages$/'], ['<span>$1</span> ', '<strong>Coloring Pages</strong>'], h($h1)) ?></h1>
            <p>Choose a drawing to print or download as a PNG.</p>
        </div>
    </section>
    <?php foreach ($homepageClusters as $i => $cluster): ?>
    <?php $collectionUrl = '/?c=' . rawurlencode($cluster['id']); ?>
    <section class="collection">
        <div class="section-heading">
            <h2><a href="<?= $collectionUrl ?>"><?= h($cluster['title']) ?></a></h2>
            <a class="view-all" href="<?= $collectionUrl ?>" aria-label="View all <?= h($cluster['title']) ?>">View all</a>
        </div>
        <div class="grid shelf">
            <?php foreach ($cluster['items'] as $item) drawing_card($item, $item['category'], $i > 0); ?>
        </div>
    </section>
    <?php endforeach; ?>
    <section class="about">
        <h2>About Coloring.G55.CO</h2>
        <p><?= $desc ?></p>
    </section>
<?php endif; ?>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
