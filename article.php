<?php
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/functions.php';

if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

$slug = $_GET['slug'];
$article = get_article_by_slug($slug);

if (!$article) {
    // 404 Handling
    http_response_code(404);
    $is_404_page = true;
    $page_title = "404 - Article Not Found";
    require_once __DIR__ . '/src/templates/header.php';
    echo "<div class='text-center py-10 main-content-for-404'><div class='max-w-2xl mx-auto'>"; // Ensure 404 uses centering too
    echo "<svg class='w-24 h-24 mx-auto text-accent-cyan mb-4' fill='none' viewBox='0 0 24 24' stroke-width='1.5' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' d='M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z' /></svg>";
    echo "<h1 class='text-4xl font-bold text-color-main mb-4'>Article Not Found</h1>";
    echo "<p class='text-color-muted'>Sorry, the article you are looking for ('" . htmlspecialchars($slug) . "') could not be found.</p>";
    echo "<a href='" . SITE_URL . "/' class='mt-6 inline-block bg-accent-blue text-white font-semibold px-6 py-2 rounded-md hover:bg-blue-700 transition-colors'>Go to Homepage</a>";
    echo "</div></div>";
    require_once __DIR__ . '/src/templates/footer.php';
    exit;
}

$page_title = htmlspecialchars($article['title']); // Set page title based on article
require_once __DIR__ . '/src/templates/header.php'; // Include header AFTER $page_title is set

// Data for sharing
$share_url = SITE_URL . '/article/' . urlencode($article['slug']);
$share_title = htmlspecialchars($article['title']);
$share_via = htmlspecialchars(SITE_NAME);

// --- DATA FETCHING FOR SIDEBARS ---
// Fetch Related Articles (from the same category, excluding current)
$num_related_posts = 5; // Number of related posts to show
$related_posts = []; // Initialize
if (isset($article['category_slug']) && isset($article['id'])) {
    $related_posts = get_articles_by_category_slug($article['category_slug'], $num_related_posts, $article['id']);
}

// Fetch Recent Posts (global, excluding current)
$num_recent_posts = 5; // Number of recent posts to show
$recent_posts_all = get_recent_articles($num_recent_posts + 1); // Fetch one extra
$recent_posts = []; // Initialize
if (isset($article['id'])) {
    foreach ($recent_posts_all as $rp) {
        if ($rp['id'] != $article['id'] && count($recent_posts) < $num_recent_posts) {
            $recent_posts[] = $rp;
        }
    }
}
// --- END OF DATA FETCHING ---
?>

<!-- Vertically Stacked Fixed Social Share Bar -->
<aside class="fixed-social-share-bar z-40 md:block">
    <div class="social-share-buttons-vertical space-y-2">
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($share_url); ?>" target="_blank" rel="noopener noreferrer" class="social-share-icon-button bg-blue-600 hover:bg-blue-700" title="Share on Facebook"><span class="sr-only">Facebook</span><svg class="md:w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($share_url); ?>&text=<?php echo urlencode($share_title); ?>&via=<?php echo urlencode($share_via); ?>" target="_blank" rel="noopener noreferrer" class="social-share-icon-button bg-sky-500 hover:bg-sky-600" title="Share on Twitter"><span class="sr-only">Twitter</span><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-.422.724-.665 1.634-.665 2.603 0 1.707.87 3.215 2.185 4.097-.807-.026-1.566-.247-2.229-.616v.065c0 2.386 1.699 4.375 3.946 4.827-.413.111-.849.171-1.296.171-.316 0-.623-.031-.922-.086.631 1.953 2.445 3.377 4.604 3.417-1.686 1.322-3.809 2.108-6.115 2.108-.398 0-.79-.023-1.175-.068 2.189 1.397 4.796 2.212 7.625 2.212 9.149 0 14.157-7.507 13.849-14.315.974-.699 1.797-1.573 2.459-2.557z"/></svg></a>
        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($share_url); ?>&title=<?php echo urlencode($share_title); ?>&summary=<?php echo urlencode(substr(strip_tags($article['excerpt'] ?? $article['content']), 0, 150) . '...'); ?>&source=<?php echo urlencode(SITE_NAME); ?>" target="_blank" rel="noopener noreferrer" class="social-share-icon-button bg-blue-700 hover:bg-blue-800" title="Share on LinkedIn"><span class="sr-only">LinkedIn</span><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.594-11.018-3.714v-2.155z"/></svg></a>
        <button id="copy-link-button" data-url="<?php echo htmlspecialchars($share_url); ?>" class="social-share-icon-button bg-slate-500 hover:bg-slate-600 dark:bg-slate-600 dark:hover:bg-slate-700" title="Copy Link"><span class="sr-only">Copy Link</span><svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg></button>
        <p id="copy-link-feedback" class="text-xs text-green-500 text-center mt-1" style="display: none; position: absolute; left: 50%; transform: translateX(-50%); background-color: var(--bg-secondary); padding: 2px 4px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">Link copied!</p>
    </div>
</aside>

<!-- Main Content Wrapper for Article and Right Sidebars -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="lg:grid lg:grid-cols-12 lg:gap-8 relative">

        <!-- Main Article Content Area -->
        <article class="lg:col-span-8 xl:col-span-9 py-6">
            <div class="card-bg shadow-xl rounded-lg p-6 md:p-8">
                 <?php if (!empty($article['image_path'])): ?>
                <div class="mb-6">
                    <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full max-h-[450px] object-cover rounded-lg">
                </div>
                <?php endif; ?>
                
                <header class="mb-6">
                    <a href="<?php echo SITE_URL; ?>/category/<?php echo urlencode($article['category_slug']); ?>" class="text-sm font-semibold uppercase tracking-wide text-accent-cyan hover:text-cyan-300 mb-2 inline-block">
                        <?php echo htmlspecialchars($article['category_name']); ?>
                    </a>
                    <h1 class="text-3xl md:text-4xl font-bold text-color-main leading-tight mb-3">
                        <?php echo htmlspecialchars($article['title']); ?>
                    </h1>
                    <p class="text-color-muted text-sm">
                        Published on <?php echo date('F j, Y', strtotime($article['published_at'])); ?>
                    </p>
                </header>

                      <?php if (!empty($article['TOC'])): ?>
                    <div class="prose prose-sm ax-w-none text-color-main dark:prose-invert toc-links-container">
                        <?php echo $article['TOC']; // Output pre-generated TOC HTML ?>
                    </div>
                <!-- </div> -->
                <?php endif; ?>
                <div class="prose prose-lg max-w-none text-color-main dark:prose-invert article-content-text">
                    <?php echo $article['content']; ?>
                </div>
            </div>
        </article>

        <!-- Right Sidebars Area (Related & Recent) -->
        <aside class="lg:col-span-4 xl:col-span-3 py-6 lg:sticky lg:top-20 self-start article-sidebars-right space-y-6">
            <!-- Related Posts Widget -->
            <?php if (!empty($related_posts)): ?>
            <div class="sidebar-widget card-bg p-4 rounded-lg shadow-md">
                <h3 class="sidebar-widget-title">Related Posts</h3>
                <div class="space-y-1">
                    <?php foreach ($related_posts as $related_post_item): ?>
                        <?php $post = $related_post_item; ?>
                        <?php include __DIR__ . '/src/templates/sidebar_post_item.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Recent Posts Widget -->
            <?php if (!empty($recent_posts)): ?>
            <div class="sidebar-widget card-bg p-4 rounded-lg shadow-md">
                <h3 class="sidebar-widget-title">Recent Posts</h3>
                <div class="space-y-1">
                    <?php foreach ($recent_posts as $recent_post_item): ?>
                        <?php $post = $recent_post_item; ?>
                        <?php include __DIR__ . '/src/templates/sidebar_post_item.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </aside>

    </div>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>