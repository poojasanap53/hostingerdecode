<article class="card-bg rounded-lg shadow-xl overflow-hidden hover:shadow-2xl transition-shadow duration-300 ease-in-out flex flex-col">
    <?php if (!empty($article['image_path'])): ?>
    <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($article['slug']); ?>">
        <img class="w-full h-56 object-cover" src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
    </a>
    <?php endif; ?>
    <div class="p-6 flex flex-col flex-grow">
        <div class="mb-2">
            <a href="<?php echo SITE_URL; ?>/category/<?php echo urlencode($article['category_slug']); ?>" class="text-xs font-semibold uppercase tracking-wide text-accent-cyan hover:text-cyan-300">
                <?php echo htmlspecialchars($article['category_name']); ?>
            </a>
        </div>
        <h2 class="text-2xl font-bold text-color-main mb-3 leading-tight">
            <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($article['slug']); ?>" class="hover:text-accent-blue transition-colors">
                <?php echo htmlspecialchars($article['title']); ?>
            </a>
        </h2>
        <p class="text-color-muted text-sm mb-4 flex-grow">
            <?php echo nl2br(htmlspecialchars($article['excerpt'])); ?>
        </p>
        <div class="mt-auto">
            <a href="<?php echo SITE_URL; ?>/article/<?php echo urlencode($article['slug']); ?>" class="text-accent-blue hover:text-blue-400 font-semibold text-sm">
                Read More →
            </a>
            <p class="text-xs text-color-muted mt-2"> <!-- Using general text-color-muted -->
                Published: <?php echo date('M j, Y', strtotime($article['published_at'])); ?>
            </p>
        </div>
    </div>
</article>