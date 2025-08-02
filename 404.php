<?php
// Set the HTTP response code to 404
http_response_code(404);

$page_title = "404 - Page Not Found"; // Set the page title
require_once __DIR__ . '/src/templates/header.php'; // Include header
?>

<div class="text-center py-12 px-4 main-content-for-404"> 
    <!-- {/* Added a specific class for potential styling */} -->
    <div class="max-w-2xl mx-auto">
        <svg class="w-32 h-32 mx-auto text-accent-cyan mb-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>

        <h1 class="text-5xl md:text-6xl font-bold text-color-main mb-4">
            404
        </h1>
        <h2 class="text-2xl md:text-3xl font-semibold text-color-main mb-6">
            Oops! Page Not Found.
        </h2>
        <p class="text-lg text-color-muted mb-8">
            Sorry, the page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>

        <?php
        // Optional: Search form
        /*
        <div class="mb-8 max-w-sm mx-auto">
            <form action="<?php echo SITE_URL; ?>/search.php" method="GET" class="flex">
                <input type="search" name="q" placeholder="Try searching our site..." class="search-input w-full rounded-r-none">
                <button type="submit" class="search-submit-button rounded-l-none rounded-r-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mx-auto">
                       <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>
            </form>
        </div>
        */
        ?>

        <div class="space-y-4 sm:space-y-0 sm:flex sm:justify-center sm:space-x-4">
            <a href="<?php echo SITE_URL; ?>/" class="inline-block w-full sm:w-auto bg-accent-blue text-white font-semibold px-6 py-3 rounded-md hover:bg-blue-700 transition-colors text-lg">
                Go to Homepage
            </a>
            <a href="<?php echo SITE_URL; ?>/contact" class="inline-block w-full sm:w-auto border border-color-default text-color-main font-semibold px-6 py-3 rounded-md hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors text-lg">
                Contact Us
            </a>
        </div>

        <?php
        // Optional: Suggest some popular links or categories
        // $popular_categories = get_categories(); // Assuming you have a way to get popular ones or just list all
        // if (!empty($popular_categories) && count($popular_categories) > 0) {
        //     echo '<div class="mt-12 pt-8 border-t border-color-default">';
        //     echo '<h3 class="text-xl font-semibold text-color-main mb-4">Or try one of these categories:</h3>';
        //     echo '<ul class="flex flex-wrap justify-center gap-x-4 gap-y-2">';
        //     $cat_count = 0;
        //     foreach ($popular_categories as $cat) {
        //         if ($cat_count >= 5) break; // Limit to 5 suggestions
        //         echo '<li><a href="'.SITE_URL.'/category.php?slug='.urlencode($cat['slug']).'" class="text-accent-cyan hover:underline">'.htmlspecialchars($cat['name']).'</a></li>';
        //         $cat_count++;
        //     }
        //     echo '</ul></div>';
        // }
        ?>
    </div>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php'; // Include footer
?>