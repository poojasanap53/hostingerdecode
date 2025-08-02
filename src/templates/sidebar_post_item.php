<?php

// Expects $post variable (or $article)
// Ensure $post['title'], $post['slug'], $post['image_path'] (optional), $post['published_at'] are available
?>
<div class="sidebar-post-item flex items-start space-x-3 py-2.5">
    <?php if (!empty($post['image_path'])): ?>
        <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($post['slug']); ?>" class="flex-shrink-0 block">
            <img class="w-20 h-12 object-cover rounded-sm" src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($post['image_path']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
        </a>
    <?php endif; ?>
    <div class="<?php echo !empty($post['image_path']) ? '' : 'w-full'; ?>">
        <h4 class="text-xs font-semibold text-color-main leading-snug hover:text-accent-blue transition-colors">
            <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($post['slug']); ?>">
                <?php
                // Truncate title if it's too long for a sidebar
                $title_limit = 55; // characters
                echo htmlspecialchars(
                    mb_strlen($post['title']) > $title_limit ? mb_substr($post['title'], 0, $title_limit) . '...' : $post['title']
                );
                ?>
            </a>
        </h4>
        <p class="text-xs text-color-muted mt-0.5">
            <?php echo date('M j, Y', strtotime($post['published_at'])); ?>
        </p>
    </div>
</div>