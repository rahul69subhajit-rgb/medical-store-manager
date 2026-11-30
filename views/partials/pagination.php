<?php
/** @var \App\Support\Pagination $pagination */
$params = $_GET;
unset($params['page']);
$query = http_build_query($params);
$pageUrl = static function (int $page) use ($query): string {
    return '?' . ($query === '' ? '' : $query . '&') . 'page=' . $page;
};
?>
<?php if ($pagination->total > $pagination->perPage): ?>
    <nav class="pagination" aria-label="Pagination">
        <span class="page-summary">Showing <?= $pagination->rangeStart() ?> to <?= $pagination->rangeEnd() ?> of <?= $pagination->total ?></span>
        <div class="page-links">
            <?php if ($pagination->hasPrevious()): ?>
                <a href="<?= e($pageUrl($pagination->previous())) ?>" aria-label="Previous page"><i data-lucide="chevron-left" aria-hidden="true"></i></a>
            <?php endif; ?>
            <?php foreach ($pagination->window() as $page): ?>
                <?php if ($page === null): ?>
                    <span class="page-gap">...</span>
                <?php elseif ($page === $pagination->page): ?>
                    <span class="current"><?= $page ?></span>
                <?php else: ?>
                    <a href="<?= e($pageUrl($page)) ?>"><?= $page ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if ($pagination->hasNext()): ?>
                <a href="<?= e($pageUrl($pagination->next())) ?>" aria-label="Next page"><i data-lucide="chevron-right" aria-hidden="true"></i></a>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
