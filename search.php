<?php
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/functions.php';

$search_query = '';
$search_results = [];
$results_count = 0;

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search_query = trim($_GET['q']);
    // Sanitize for display, though a more robust solution might be needed for complex inputs
    $display_query = htmlspecialchars($search_query);

    // Perform the search
    $search_results = search_articles($search_query, 10); // Show up to 10 results per page initially
    $results_count = count($search_results); // Simple count for now
    // For actual total count for pagination, search_articles would need to return total found or do a separate COUNT(*) query.

    $page_title = "Search Results for \"" . $display_query . "\"";
} else {
    $page_title = "Search";
    // Optional: Redirect to homepage or show a message if no query
    // header("Location: " . SITE_URL . "/");
    // exit;
}

require_once __DIR__ . '/src/templates/header.php';
?>

<div class="px-4 py-2 space-y-8">
    <header class="search-page-header border-b-2 border-accent-cyan pb-4 mb-8">
        <h1 class="text-4xl font-bold text-color-main">
            <?php echo $page_title; ?>
        </h1>
        <?php if (!empty($search_query) && $results_count > 0): ?>
            <p class="text-color-muted mt-2">Found <?php echo $results_count; ?> result(s) for "<strong><?php echo $display_query; ?></strong>".</p>
        <?php elseif (!empty($search_query) && $results_count === 0): ?>
            <p class="text-color-muted mt-2">No results found for "<strong><?php echo $display_query; ?></strong>". Try a different search term.</p>
        <?php else: ?>
            <p class="text-color-muted mt-2">Please enter a search term in the bar above.</p>
        <?php endif; ?>
    </header>

    <?php if (!empty($search_results)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($search_results as $article_item): ?>
                <?php $article = $article_item; // Set $article for the include ?>
                <?php include __DIR__ . '/src/templates/article_card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?php // Pagination links would go here in a future step ?>
    <?php elseif (!empty($search_query)): ?>
        <?php // Message already shown in header if no results for a query ?>
    <?php endif; ?>

    <?php if (empty($search_query)): ?>
        <div class="text-center py-10">
            <svg class="w-16 h-16 mx-auto text-color-muted mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <p class="text-xl text-color-muted">Enter a keyword or phrase to search our articles.</p>
        </div>
    <?php endif; ?>

</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>