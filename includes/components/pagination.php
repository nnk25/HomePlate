<?php
/**
 * Pagination component.
 *
 * Expected variables (set by the calling page before include):
 * - $totalRows (int) Total number of matching rows
 * - $limit (int) Rows per page
 *
 * Optional:
 * - $pageParam (string) Query param name for page (default: 'page')
 * - $maxLinks (int) Max numbered links to show (default: 7)
 */

$pageParam = isset($pageParam) && is_string($pageParam) && $pageParam !== '' ? $pageParam : 'page';
$maxLinks = isset($maxLinks) && is_numeric($maxLinks) ? (int) $maxLinks : 7;
$maxLinks = max(5, min(15, $maxLinks));

$totalRows = isset($totalRows) && is_numeric($totalRows) ? (int) $totalRows : 0;
$limit = isset($limit) && is_numeric($limit) ? (int) $limit : 0;

if ($limit < 1) {
    $limit = 20;
}

$currentPage = isset($_GET[$pageParam]) && is_numeric($_GET[$pageParam]) ? (int) $_GET[$pageParam] : 1;
$currentPage = max(1, $currentPage);

$totalPages = (int) ceil($totalRows / $limit);
if ($totalPages <= 1) {
    return;
}

function _hp_build_page_url(string $pageParam, int $page): string
{
    $params = $_GET;
    $params[$pageParam] = (string) $page;
    $query = http_build_query($params);
    $path = $_SERVER['PHP_SELF'] ?? '';
    return $path . ($query ? ('?' . $query) : '');
}

$half = (int) floor($maxLinks / 2);
$start = max(1, $currentPage - $half);
$end = min($totalPages, $start + $maxLinks - 1);
// Re-adjust start if we're at the end.
$start = max(1, $end - $maxLinks + 1);
?>

<div class="pagination">
    <?php if ($currentPage > 1): ?>
        <a class="page-btn" href="<?= htmlspecialchars(_hp_build_page_url($pageParam, $currentPage - 1), ENT_QUOTES) ?>">&laquo; Previous</a>
    <?php else: ?>
        <span class="page-btn disabled">&laquo; Previous</span>
    <?php endif; ?>

    <?php if ($start > 1): ?>
        <a class="page-btn" href="<?= htmlspecialchars(_hp_build_page_url($pageParam, 1), ENT_QUOTES) ?>">1</a>
        <?php if ($start > 2): ?>
            <span class="page-ellipsis">…</span>
        <?php endif; ?>
    <?php endif; ?>

    <?php for ($p = $start; $p <= $end; $p++): ?>
        <?php if ($p === $currentPage): ?>
            <span class="page-btn active"><?= $p ?></span>
        <?php else: ?>
            <a class="page-btn" href="<?= htmlspecialchars(_hp_build_page_url($pageParam, $p), ENT_QUOTES) ?>"><?= $p ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($end < $totalPages): ?>
        <?php if ($end < $totalPages - 1): ?>
            <span class="page-ellipsis">…</span>
        <?php endif; ?>
        <a class="page-btn" href="<?= htmlspecialchars(_hp_build_page_url($pageParam, $totalPages), ENT_QUOTES) ?>"><?= $totalPages ?></a>
    <?php endif; ?>

    <?php if ($currentPage < $totalPages): ?>
        <a class="page-btn" href="<?= htmlspecialchars(_hp_build_page_url($pageParam, $currentPage + 1), ENT_QUOTES) ?>">Next &raquo;</a>
    <?php else: ?>
        <span class="page-btn disabled">Next &raquo;</span>
    <?php endif; ?>
</div>
