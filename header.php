<?php
require_once __DIR__ . '/ui.php';
$navByLetter = [];
foreach (($grouped['clusters'] ?? []) as $cluster) {
    $category = $cluster[0] ?? null;
    if (!is_array($category) || empty($category['id']) || empty($category['name'])) {
        continue;
    }
    $letter = strtoupper(substr($category['name'], 0, 1));
    $navByLetter[$letter][] = $category;
}
ksort($navByLetter);
?>
<header class="site-header">
    <div class="wrap masthead">
        <a class="logo" href="/" aria-label="Coloring.G55.CO home"></a>
        <div class="search">
            <div class="gcse-searchbox-only"></div>
            <form class="search-fallback" action="https://www.google.com/search" role="search">
                <input type="hidden" name="sitesearch" value="coloring.g55.co">
                <input type="search" name="q" placeholder="Search coloring pages" aria-label="Search coloring pages" required>
            </form>
        </div>
        <div class="utilities">
            <button class="browse" type="button" aria-expanded="false" aria-controls="category-panel">Categories</button>
            <button class="install" type="button" hidden aria-label="Install app"><span>Install app</span></button>
        </div>
    </div>
    <nav class="category-nav" aria-label="Browse coloring page categories">
        <div class="wrap">
            <div class="alphabet">
                <span>Browse by letter</span>
                <ul class="letters">
                    <?php foreach (array_keys($navByLetter) as $letter): ?>
                    <li><button class="letter" type="button" aria-controls="category-panel" aria-expanded="false" aria-label="Browse <?= h($letter) ?> categories" data-letter="<?= h($letter) ?>"><?= h($letter) ?></button></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="category-panel" id="category-panel" hidden>
                <?php foreach ($navByLetter as $letter => $group): ?>
                <ul class="category-group" data-letter="<?= h($letter) ?>">
                    <?php foreach ($group as $category): ?>
                    <li><a class="tag" href="/?c=<?= rawurlencode($category['id']) ?>"<?= ($cid ?? '') === $category['id'] ? ' aria-current="page"' : '' ?>><?= h($category['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
</header>
