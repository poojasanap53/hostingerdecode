<?php
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/functions.php';

if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

$category_slug = $_GET['slug'];
$category = get_category_details_by_slug($category_slug);

if (!$category) {
    // ... (404 handling as before) ...
    $page_title = "Category Not Found";
    require_once __DIR__ . '/src/templates/header.php';
    echo "<div class='text-center py-10'><h1 class='text-3xl font-bold text-color-main mb-4'>404 - Category Not Found</h1><p class='text-color-muted'>Sorry, the category ('" . htmlspecialchars($category_slug) . "') could not be found.</p><a href='" . SITE_URL . "/' class='mt-6 inline-block bg-accent-blue text-white font-semibold px-6 py-2 rounded-md hover:bg-blue-700'>Go to Homepage</a></div>";
    require_once __DIR__ . '/src/templates/footer.php';
    exit;
}

$page_title = htmlspecialchars($category['name']);

// Fetch articles for the hero grid (e.g., 1 large + 4 small = 5 total)
$num_hero_main = 1;
$num_hero_side = 4; // As in the example image
$total_hero_articles = $num_hero_main + $num_hero_side;
$hero_articles_data = get_articles_by_category_slug($category_slug, $total_hero_articles);

// Separate hero articles
$hero_main_article = null;
$hero_side_articles = [];
if (!empty($hero_articles_data)) {
    $hero_main_article = array_shift($hero_articles_data);
    $hero_side_articles = $hero_articles_data; // The rest
}

// Fetch remaining articles for the standard grid (paginated later)
// For now, let's fetch more and exclude the ones already in hero.
$ids_to_exclude_for_main_list = [];
if ($hero_main_article) $ids_to_exclude_for_main_list[] = $hero_main_article['id'];
foreach ($hero_side_articles as $side_article) {
    $ids_to_exclude_for_main_list[] = $side_article['id'];
}

// We need to modify get_articles_by_category_slug to accept an array of IDs to exclude,
// or fetch more and filter in PHP for simplicity now.
// Let's fetch a larger batch and then filter. This isn't ideal for performance with many articles.
$articles_for_standard_list_raw = get_articles_by_category_slug($category_slug, 20); // Fetch more
$articles_in_category_standard_list = [];
foreach($articles_for_standard_list_raw as $article_item) {
    if (!in_array($article_item['id'], $ids_to_exclude_for_main_list)) {
        $articles_in_category_standard_list[] = $article_item;
    }
}
// Optionally limit the standard list further:
// $articles_in_category_standard_list = array_slice($articles_in_category_standard_list, 0, 9); // Show 9 in standard grid


require_once __DIR__ . '/src/templates/header.php';
?>

<div class="px-4 py-12 space-y-8">
    <!-- Breadcrumbs -->
    <nav aria-label="Breadcrumb" class="breadcrumbs">
        <ol>
            <li><a href="<?php echo SITE_URL; ?>/">Home</a></li>
            <?php // In a real scenario, if categories can be nested, you'd loop through parents ?>
            <li class="current" aria-current="page"><?php echo htmlspecialchars($category['name']); ?></li>
        </ol>
    </nav>

    <header class="category-page-header flex justify-between items-center border-b-2 border-color-default pb-4 mb-6">
        <h1 class="text-3xl md:text-4xl font-bold text-color-main">
            <?php echo htmlspecialchars($category['name']); ?>
        </h1>
        <!-- <div class="relative hidden sm:block"> <?php // Placeholder for "LATEST" filter ?>
            <button class="text-sm font-medium text-color-muted hover:text-color-main inline-flex items-center px-3 py-1.5 border border-color-default rounded-md">
                LATEST
                <svg class="ml-1 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
        </div> -->
    </header>

    <!-- Featured Hero Grid -->
    <?php if ($hero_main_article): ?>
    <section class="category-hero-grid">
        <!-- Main Hero Article -->
        <article class="hero-main-article">
            <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($hero_main_article['slug']); ?>">
                <?php if (!empty($hero_main_article['image_path'])): ?>
                    <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($hero_main_article['image_path']); ?>" alt="<?php echo htmlspecialchars($hero_main_article['title']); ?>">
                <?php else: ?>
                    <div class="w-full aspect-video bg-slate-200 dark:bg-slate-700 rounded-md flex items-center justify-center text-color-muted"><span>No Image</span></div>
                <?php endif; ?>
            </a>
            <div class="hero-main-article-content">
                <h2 class="hover:text-accent-blue transition-colors">
                    <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($hero_main_article['slug']); ?>">
                        <?php echo htmlspecialchars($hero_main_article['title']); ?>
                    </a>
                </h2>
                <p class="meta">
                    <?php // You might want to add author here if you have it ?>
                    <?php echo date('F j, Y', strtotime($hero_main_article['published_at'])); ?>
                </p>
            </div>
        </article>

        <!-- Side Articles -->
        <?php if (!empty($hero_side_articles)): ?>
        <div class="hero-side-articles">
            <?php foreach($hero_side_articles as $side_article): ?>
            <article class="hero-side-article-item">
                <?php if (!empty($side_article['image_path'])): ?>
                <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($side_article['slug']); ?>" class="flex-shrink-0">
                    <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($side_article['image_path']); ?>" alt="<?php echo htmlspecialchars($side_article['title']); ?>">
                </a>
                <?php endif; ?>
                <div class="hero-side-article-item-content <?php echo empty($side_article['image_path']) ? 'w-full' : ''; ?>">
                    <h3 class="hover:text-accent-blue transition-colors">
                        <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($side_article['slug']); ?>">
                            <?php echo htmlspecialchars($side_article['title']); ?>
                        </a>
                    </h3>
                    <p class="meta">
                        <?php echo date('M j, Y', strtotime($side_article['published_at'])); ?>
                    </p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; // end if hero_main_article ?>


    <!-- Standard List/Grid of Remaining Articles -->
    <section class="standard-article-list mt-12">
        <?php if (!empty($articles_in_category_standard_list)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($articles_in_category_standard_list as $article_item): ?>
                    <?php $article = $article_item; ?>
                    <?php include __DIR__ . '/src/templates/article_card.php'; ?>
                <?php endforeach; ?>
            </div>
            <?php // Pagination for standard list would go here ?>
        <?php elseif (!$hero_main_article): // Only show if no articles at all in category ?>
            <div class="text-center py-10">
                <p class="text-2xl text-color-muted">No articles found in "<?php echo htmlspecialchars($category['name']); ?>" category yet.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>