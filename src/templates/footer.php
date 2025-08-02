<?php
// We need access to categories for the footer links
// If not already included, ensure functions.php is available
// require_once __DIR__ . '/../functions.php'; // Usually included by header.php
$footer_categories = get_categories(); // Assuming get_categories() is available

// Define your social media links here
// At the top of src/templates/footer.php
$social_media_links = [
    'Facebook' => '#', // Replace with actual URL
    'Twitter' => 'https://twitter.com/yourprofile',   // Replace with actual URL
    'LinkedIn' => 'https://linkedin.com/in/yourprofile', // Replace with actual URL
    'Instagram' => '#',// Replace with actual URL
];
?>
</main> <?php // Closing tag for main content from header.php ?>

    <footer class="nav-bg border-t border-color-default mt-16 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">

                <!-- Column 1: Logo and Site Name/Description -->
                <div class="space-y-4">
                    <a href="<?php echo SITE_URL; ?>/" class="flex items-center space-x-3">
                        <img class="h-20 w-auto" src="<?php echo SITE_URL; ?>/assets/images/logo.jpeg" alt="<?php echo htmlspecialchars(SITE_NAME); ?> Logo">
                       
                    </a>
                    <p class="text-color-muted text-sm">
                        Your daily source for the latest advancements in technology. Explore insights into Cloud, IoT, Blockchain, AI, and more.
                    </p>
                </div>

                <!-- Column 2: Categories -->
                <div>
                    <h3 class="text-lg font-semibold text-color-main mb-4">Categories</h3>
                    <ul class="space-y-2">
                        <?php if (!empty($footer_categories)): ?>
                            <?php foreach ($footer_categories as $cat): ?>
                                <li>
                                    <a href="<?php echo SITE_URL; ?>/category/<?php echo urlencode($cat['slug']); ?>" class="text-color-muted hover:text-accent-cyan transition-colors text-sm">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 3: Pages and Social Media -->
                <div>
                    <h3 class="text-lg font-semibold text-color-main mb-4">Quick Links</h3>
                    <ul class="space-y-2 mb-6">
                        <li><a href="<?php echo SITE_URL; ?>/about" class="text-color-muted hover:text-accent-cyan transition-colors text-sm">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact" class="text-color-muted hover:text-accent-cyan transition-colors text-sm">Contact</a></li>
                        <?php // Add more static page links here if needed ?>
                    </ul>

                    <h3 class="text-lg font-semibold text-color-main mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <?php foreach ($social_media_links as $name => $url): ?>
                            <?php if ($url !== '#'): // Only show if URL is set ?>
                            <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer" class="text-color-muted hover:text-accent-blue transition-colors" title="<?php echo $name; ?>">
                                <span class="sr-only"><?php echo $name; ?></span>
                                <?php
                                // Basic SVG icons (replace with your preferred SVGs or an icon library)
                                if ($name === 'Facebook') echo '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>';
                                if ($name === 'Twitter') echo '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-.422.724-.665 1.634-.665 2.603 0 1.707.87 3.215 2.185 4.097-.807-.026-1.566-.247-2.229-.616v.065c0 2.386 1.699 4.375 3.946 4.827-.413.111-.849.171-1.296.171-.316 0-.623-.031-.922-.086.631 1.953 2.445 3.377 4.604 3.417-1.686 1.322-3.809 2.108-6.115 2.108-.398 0-.79-.023-1.175-.068 2.189 1.397 4.796 2.212 7.625 2.212 9.149 0 14.157-7.507 13.849-14.315.974-.699 1.797-1.573 2.459-2.557z"/></svg>';
                                if ($name === 'LinkedIn') echo '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.594-11.018-3.714v-2.155z"/></svg>';
                                if ($name === 'Instagram') echo '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.85s-.012 3.584-.07 4.85c-.148 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.069-4.85.069s-3.584-.012-4.85-.07c-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.85s.012-3.584.07-4.85c.149-3.225 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.85-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948s.014 3.667.072 4.947c.2 4.359 2.618 6.78 6.98 6.98 1.281.059 1.689.073 4.948.073s3.667-.014 4.947-.072c4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.947s-.014-3.667-.072-4.947c-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>';
                                ?>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Copyright and Legal Links -->
            <div class="mt-8 pt-8 border-t border-color-default flex flex-col sm:flex-row justify-between items-center text-sm">
                <p class="text-color-muted mb-4 sm:mb-0">
                    © <?php echo date('Y'); ?> <?php echo htmlspecialchars(SITE_NAME); ?>. All Rights Reserved.
                </p>
                <ul class="flex flex-wrap justify-center sm:justify-end space-x-4">
                    <li><a href="<?php echo SITE_URL; ?>/sitemap.xml" class="text-color-muted hover:text-accent-cyan transition-colors">XML</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/html-sitemap.php" class="text-color-muted hover:text-accent-cyan transition-colors">Sitemap</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/privacy-policy.php" class="text-color-muted hover:text-accent-cyan transition-colors">Privacy Policy</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/terms-conditions.php" class="text-color-muted hover:text-accent-cyan transition-colors">Terms & Conditions</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
</body>
</html>