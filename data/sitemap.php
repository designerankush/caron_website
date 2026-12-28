<?php

require_once __DIR__ . '/includes/blog-data.php';
require_once __DIR__ . '/includes/portfolio-data.php';

header('Content-Type: application/xml; charset=UTF-8');

$baseUrl = 'https://caroninfotech.com';

$urls = [];

// 1. Main website pages
$staticPages = [
    '/',
    '/about',
    '/services',
    '/saas-development',
    '/web-development',
    '/mobile-development',
    '/ui-ux-design',
    '/game-development',
    '/automation-integrations',
    '/ar-vr-development',
    '/ai-dapps-development',
    '/blockchain-development',
    '/3d-design-animation',
    '/digital-marketing',
    '/portfolio',
    '/eyeglass-case-study',
    '/level-up-case-study',
    '/blushbar-case-study',
    '/blog',
    '/careers',
    '/faq',
    '/contact',
    '/start-a-project',
    '/social'
];

foreach ($staticPages as $path) {
    $urls[$baseUrl . $path] = null;
}

// 2. Published blog articles
foreach (ci_blog_all() as $post) {

    if (empty($post['slug'])) {
        continue;
    }

    $url = $baseUrl . ci_blog_url($post['slug']);

    $urls[$url] = $post['updated']
        ?? $post['date']
        ?? null;
}

// 3. Portfolio projects
foreach (ci_pf_projects() as $project) {

    if (empty($project['slug'])) {
        continue;
    }

    $url = $baseUrl . ci_pf_detail($project);

    $urls[$url] = null;
}

// 4. Career openings
$jobs = require __DIR__ . '/data/jobs.php';

foreach ($jobs as $job) {

    if (empty($job['slug'])) {
        continue;
    }

    $url = $baseUrl . '/career?slug='
        . rawurlencode($job['slug']);

    $urls[$url] = null;
}

// 5. Generate XML sitemap
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";

echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($urls as $url => $lastmod) {

    echo "  <url>\n";

    echo '    <loc>' . htmlspecialchars(
        $url,
        ENT_XML1 | ENT_QUOTES,
        'UTF-8'
    ) . "</loc>\n";

    if (
        $lastmod &&
        preg_match('/^\d{4}-\d{2}-\d{2}$/D', $lastmod)
    ) {
        echo '    <lastmod>'
            . $lastmod
            . "</lastmod>\n";
    }

    echo "  </url>\n";
}

echo '</urlset>';