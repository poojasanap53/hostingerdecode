<?php
// Set the content type to XML
header('Content-Type: application/xml; charset=utf-8');

// Include necessary files
require_once __DIR__ . '/src/config.php'; // For SITE_URL
require_once __DIR__ . '/src/functions.php'; // For fetching articles and categories

// Start XML Output
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Helper function to output a URL entry
function add_url_to_sitemap($loc, $lastmod = null, $changefreq = 'daily', $priority = '0.8') {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
    if ($lastmod) {
        // Format date to W3C Datetime format (YYYY-MM-DDThh:mm:ss+TZD)
        // Example: 2023-10-27T10:30:00+00:00
        // For simplicity, we'll use YYYY-MM-DD
        echo "    <lastmod>" . date('Y-m-d', strtotime($lastmod)) . "</lastmod>\n";
    }
    echo "    <changefreq>" . $changefreq . "</changefreq>\n";
    echo "    <priority>" . $priority . "</priority>\n";
    echo "  </url>\n";
}

// 1. Homepage
add_url_to_sitemap(SITE_URL . '/', date('Y-m-d'), 'daily', '1.0'); // Assuming homepage updates daily

// 2. Static Pages (About, Contact, etc.)
add_url_to_sitemap(SITE_URL . '/about', null, 'monthly', '0.7'); // Or SITE_URL . '/about' if pretty URLs are fully working
add_url_to_sitemap(SITE_URL . '/contact', null, 'monthly', '0.7');
add_url_to_sitemap(SITE_URL . '/privacy-policy', null, 'yearly', '0.3');
add_url_to_sitemap(SITE_URL . '/terms-conditions', null, 'yearly', '0.3');
// Add your HTML sitemap page itself if you create one
add_url_to_sitemap(SITE_URL . '/sitemap.php', null, 'daily', '1.0');


// 3. Category Pages
$categories = get_categories(); // Assuming this function returns all categories
if (!empty($categories)) {
    foreach ($categories as $category) {
        // Assuming you have a way to get the last modified date of a category
        // (e.g., the publish date of the latest article in it). For now, omitting lastmod.
        add_url_to_sitemap(SITE_URL . '/category/' . urlencode($category['slug']), null, 'daily', '1.0');
    }
}

// 4. Article Pages
// You might want to limit the number of articles in the sitemap if you have thousands,
// or create sitemap index files. For now, let's assume a manageable number.
// Modify get_recent_articles to fetch ALL articles or use a new function.
// For this example, let's create a temporary function or assume get_recent_articles can fetch many.

// Option A: Use get_recent_articles with a high limit (not ideal for very large sites)
// $all_articles = get_recent_articles(1000); // Fetch up to 1000 recent articles

// Option B: Create a new function get_all_articles_for_sitemap() in functions.php
function get_all_articles_for_sitemap() {
    $conn = get_db_connection();
    $sql = "SELECT slug, GREATEST(published_at, updated_at) as last_modified FROM articles WHERE published_at <= NOW() ORDER BY published_at DESC";
    $result = $conn->query($sql);
    $articles = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
    }
    return $articles;
}
$all_articles = get_all_articles_for_sitemap();


if (!empty($all_articles)) {
    foreach ($all_articles as $article) {
        add_url_to_sitemap(
            SITE_URL . '/article/' . urlencode($article['slug']),
            $article['last_modified'], // Use the article's last modified date
            'weekly', // Or 'monthly' if articles don't update often
            '1.0'
        );
    }
}

// End XML Output
echo '</urlset>' . "\n";
?>