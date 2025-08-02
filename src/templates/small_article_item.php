<?php


// Expects $article variable to be set before including.
// $article should have keys like 'slug', 'title', 'image_path', 'published_at'.
?>
<div class="flex items-start space-x-3 py-3 border-b border-color-default last:border-b-0">
    <?php if (!empty($article['image_path'])): ?>
        <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($article['slug']); ?>" class="flex-shrink-0">
            <?php // Assuming $article['image_path'] is just the filename like 'my-image.jpg'
                  // and your images are in public/assets/images/
                  // The SITE_URL (http://localhost/thefuturedecode) combined with /assets/images/...
                  // will be correctly routed by the root .htaccess to public/assets/images/...
            ?>
            <img class="w-20 h-16 object-cover rounded" src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
        </a>
    <?php endif; ?>
    <div class="<?php echo !empty($article['image_path']) ? '' : 'w-full'; ?>">
        <h3 class="text-sm font-semibold text-color-main leading-tight mb-1">
            <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($article['slug']); ?>" class="hover:text-accent-blue transition-colors">
                <?php echo htmlspecialchars($article['title']); ?>
            </a>
        </h3>
        <p class="text-xs text-color-muted">
            <?php echo date('M j, Y', strtotime($article['published_at'])); ?>
        </p>
    </div>
</div>