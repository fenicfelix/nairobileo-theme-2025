<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <sitemap>
        <loc><?= route('google_news_sitemap.index'); ?></loc>
        <lastmod><?= gmdate('Y-m-d\TH:i:s+00:00'); ?></lastmod>
    </sitemap>
    <sitemap>
        <loc><?= route('posts_sitemap.index'); ?></loc>
        <lastmod><?= gmdate('Y-m-d\TH:i:s+00:00'); ?></lastmod>
    </sitemap>
    <sitemap>
        <loc><?= route('categories_sitemap'); ?></loc>
        <lastmod><?= gmdate('Y-m-d\TH:i:s+00:00'); ?></lastmod>
    </sitemap>
    <sitemap>
        <loc><?= route('tags_sitemap'); ?></loc>
        <lastmod><?= gmdate('Y-m-d\TH:i:s+00:00'); ?></lastmod>
    </sitemap>
    <sitemap>
        <loc><?= route('authors_sitemap'); ?></loc>
        <lastmod><?= gmdate('Y-m-d\TH:i:s+00:00'); ?></lastmod>
    </sitemap>
    <sitemap>
        <loc><?= route('pages_sitemap'); ?></loc>
        <lastmod><?= gmdate('Y-m-d\TH:i:s+00:00'); ?></lastmod>
    </sitemap>
</sitemapindex>