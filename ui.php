<?php
function drawing_card(array $item, string $category, bool $lazy = true): void {
    $id = $item['id'];
    $src = $item['image'] ?? '/categories/' . $category . '/' . $id . '.png';
    ?>
    <a class="thumbnail" href="/page.php?id=<?= rawurlencode($id) ?>&amp;c=<?= rawurlencode($category) ?>" aria-label="<?= h($item['title']) ?>">
        <img src="<?= h($src) ?>" alt="<?= h(makeImageAlt($id)) ?>"<?= $lazy ? ' loading="lazy"' : '' ?> decoding="async">
        <span><?= h(preg_replace('/ Coloring Page$/i', '', $item['title'])) ?></span>
    </a>
    <?php
}

function related_categories(array $group, string $cid, string $label): void {
    if (!$group) return;
    ?>
    <nav class="cluster" aria-label="<?= h($label) ?>">
        <h2><?= h($label) ?></h2>
        <ul class="topics">
            <?php foreach ($group as $c): ?>
            <li><a class="tag" href="/?c=<?= rawurlencode($c['id']) ?>"<?= $c['id'] === $cid ? ' aria-current="page"' : '' ?>><?= h($c['name']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
}
