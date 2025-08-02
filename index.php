<?php

// http_response_code(404);
// $is_404_page = true; // Signal to header.php
// $page_title = "404 - Page Not Found";


require_once __DIR__ . '/src/templates/header.php';
$page_title = "Latest Tech News & Insights";

$carousel_articles = get_recent_articles(5); // Get 5 latest articles
$all_categories = get_categories();

// Define how many articles per category section: 1 featured + N small
$num_featured_per_category = 1;
$num_small_per_category = 3; // Number of smaller articles to show
$total_articles_per_category = $num_featured_per_category + $num_small_per_category;
?>



<div class="px-4 py-2 space-y-8">

    <!-- Latest News Simple Carousel Section -->
    <section class="latest-news-carousel py-10">
        <div class="section-header">
            <h2>Latest News</h2>
        </div>
        <?php if (!empty($carousel_articles) && count($carousel_articles) > 0): ?>
            <div class="simple-carousel-container ">
                <div class="simple-carousel-track">
                    <?php foreach ($carousel_articles as $index => $article): ?>
                        <div class="simple-carousel-slide <?php echo ($index === 0) ? 'active' : ''; ?>">
                            <?php include __DIR__ . '/src/templates/article_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($carousel_articles) > 1): ?>
                <button class="simple-carousel-button prev" aria-label="Previous slide">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </button>
                <button class="simple-carousel-button next" aria-label="Next slide">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p class="text-color-muted">No recent news found yet.</p>
        <?php endif; ?>
    </section>

    <!-- Category Sections -->
   <?php if (!empty($all_categories)): ?>
        <?php foreach ($all_categories as $category): ?>
            <?php
            // Fetch articles for this category (1 featured + N small)
            $category_articles_all = get_articles_by_category_slug($category['slug'], $total_articles_per_category);
            ?>
            <?php if (!empty($category_articles_all)): ?>
            <section class="category-featured-section">
                <div class="section-header">
                    <h2><?php echo htmlspecialchars($category['name']); ?></h2>
                    <a href="<?php echo SITE_URL; ?>/category/<?php echo urlencode($category['slug']); ?>" class="view-all-link">
    View All →
</a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                    <?php
                    // Separate the featured article from the smaller ones
                    $featured_article = array_shift($category_articles_all); // Takes the first article
                    $small_articles = $category_articles_all; // The rest are small articles
                    ?>

                    <!-- Featured Article (takes 2 columns on large screens) -->
                    <div class="lg:col-span-2">
                        <?php if ($featured_article): ?>
                            <?php
                                // We can reuse article_card.php for the featured one,
                                // or create a dedicated featured_article_card.php if more customization is needed.
                                // For now, reusing article_card.php.
                                $article = $featured_article;
                            ?>
                            <?php include __DIR__ . '/src/templates/article_card.php'; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Smaller Articles List (takes 1 column on large screens) -->
                    <div class="lg:col-span-1">
                        <?php if (!empty($small_articles)): ?>
                            <div class="space-y-0"> <?php // Remove space-y if small_article_item has its own py ?>
                                <?php foreach ($small_articles as $small_article_item): ?>
                                    <?php $article = $small_article_item; /* Set $article for include */ ?>
                                    <?php include __DIR__ . '/src/templates/small_article_item.php'; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif($featured_article): // Show message if only featured article exists ?>
                             <p class="text-color-muted text-sm mt-4 lg:mt-0">No other recent articles in this category.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/src/templates/footer.php'; ?>