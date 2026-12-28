<?php
    require_once __DIR__.'/includes/blog-data.php';
    $posts = ci_blog_all();
    $q = ci_blog_param('q'); $category = ci_blog_param('category');
    $categories = [];
    foreach($posts as $p) $categories[$p['category']] = ($categories[$p['category']] ?? 0)+1;
    ksort($categories);
    if (!isset($categories[$category])) $category = '';
    $filtered = array_values(array_filter($posts,function($p) use($q,$category) {
        if ($category !== '' && $p['category'] !== $category) return false;
        return $q === '' || stripos($p['title'].' '.$p['excerpt'].' '.$p['category'].' '.implode(' ',$p['tags']), $q) !== false;
    }));
    $featured=null;
    if ($q==='' && $category==='' && $posts) {
        foreach($posts as $p) if($p['featured']) { $featured=$p; break; }
        if (!$featured) $featured=$posts[0];
        if (count($posts)>1) $filtered=array_values(array_filter($filtered,function($p)use($featured){return $p['slug']!==$featured['slug'];}));
    }
    $perPage=6; $total=count($filtered); $pages=max(1,(int)ceil($total/$perPage));
    $page=max(1,min($pages,(int)ci_blog_param('page')));
    if ($page!==1) $featured=null;
    $paged=array_slice($filtered,($page-1)*$perPage,$perPage);

    $page_title = 'Technology Insights & Blog | Caron Infotech';
    $meta_description = 'Explore practical perspectives on software development, SaaS, design, AI, mobile apps and digital innovation from Caron Infotech.';

    // Dynamic canonical URL
    $canonical = 'https://caroninfotech.com'
        . ci_blog_list_url($q, $category, $page);

    // Unique pagination title
    if ($page > 1) {
        $page_title = 'Technology Insights - Page '
            . $page . ' | Caron Infotech';
    }

    // Prevent indexing of internal search and filtered listings
    if ($q !== '' || $category !== '') {
        $meta_robots = 'noindex, follow';
    }

    include 'includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/blog-v2.css">
<main class="ci-blog">
    <section class="ci-blog-hero">
        <div class="container">
            <div class="ci-blog-hero-top">
                <p class="ci-blog-kicker"><span></span> Caron insights</p>
                <div class="ci-blog-hero-copy">
                    <h1>Ideas for a<br><em>digital future.</em></h1>
                    <p>Practical insights on design, engineering and emerging technology to help you make better product
                        decisions.</p>
                </div>
            </div>
            <?php if($featured): ?>
            <article class="ci-blog-feature">
                <a class="ci-blog-feature-image" href="<?=ci_blog_e(ci_blog_url($featured['slug']))?>"
                    aria-label="<?=ci_blog_e($featured['title'])?>">
                    <?php if($featured['image']): ?><img src="<?=ci_blog_e($featured['image'])?>"
                        alt="<?=ci_blog_e(ci_blog_text($featured['image_alt'] ?? '') ?: $featured['title'])?>"
                        fetchpriority="high" width="1000" height="650"><?php else: ?><span
                        class="ci-blog-image-fallback"><?=ci_blog_e($featured['category'])?></span><?php endif; ?>
                </a>
                <div class="ci-blog-feature-content">
                    <div class="ci-blog-feature-top"><span class="ci-blog-kicker"><span></span> Featured
                            article</span><span><?=ci_blog_e($featured['category'])?></span></div>
                    <h2><a href="<?=ci_blog_e(ci_blog_url($featured['slug']))?>"><?=ci_blog_e($featured['title'])?></a></h2>
                    <p><?=ci_blog_e($featured['excerpt'])?></p>
                    <div class="ci-blog-feature-footer">
                        <div class="ci-blog-author"><span class="ci-blog-author-mark">C</span>
                            <div><strong><?=ci_blog_e($featured['author'])?></strong><small><?=ci_blog_e(ci_blog_display_date($featured))?>
                                    · <?=$featured['minutes']?> min read</small></div>
                        </div><a class="ci-blog-round" href="<?=ci_blog_e(ci_blog_url($featured['slug']))?>"
                            aria-label="Read featured article">↗</a>
                    </div>
                </div>
            </article>
            <?php endif; ?>
        </div>
    </section>
    <section class="ci-blog-section" id="articles">
        <div class="container">
            <div class="ci-blog-section-head">
                <div>
                    <p class="ci-blog-kicker"><span></span> Explore our knowledge</p>
                    <h2><?=($q!==''||$category!=='')?'Explore <em>articles.</em>':'Latest <em>perspectives.</em>'?></h2>
                </div>
                <form action="/blog#articles" method="get" class="ci-blog-search"><label class="ci-blog-sr"
                        for="ci-blog-search">Search articles</label><input type="search" id="ci-blog-search" name="q"
                        value="<?=ci_blog_e($q)?>" placeholder="Search articles…"><?php if($category!==''): ?><input
                        type="hidden" name="category" value="<?=ci_blog_e($category)?>"><?php endif; ?>
                    <button type="submit" aria-label="Search">Search</button>
                </form>
            </div>
            <nav class="ci-blog-filters" aria-label="Article categories"><a
                    href="<?=ci_blog_e(ci_blog_list_url($q))?>#articles"
                    <?= $category===''?'aria-current="page"':'' ?>>All articles <small><?=count($posts)?></small></a>
                <?php foreach($categories as $name=>$n): ?><a href="<?=ci_blog_e(ci_blog_list_url($q,$name))?>#articles"
                    <?= $category===$name?'aria-current="page"':'' ?>><?=ci_blog_e($name)?>
                    <small><?=$n?></small></a><?php endforeach; ?></nav>
            <div class="ci-blog-results"><span><?=$total?>
                    <?= $total===1?'article':'articles' ?><?= $q!==''?' matching “'.ci_blog_e($q).'”':'' ?></span><?php if($q!==''||$category!==''): ?><a
                    href="/blog#articles">Clear filters ↗</a><?php else: ?><span>Newest first</span><?php endif; ?>
            </div>
            <?php if($paged): ?><div class="ci-blog-grid">
                <?php foreach($paged as $card) include __DIR__.'/includes/blog-card.php'; ?></div><?php else: ?><div
                class="ci-blog-empty">
                <h3>No matching articles</h3>
                <p>Try a different keyword or explore another topic.</p><a class="ci-blog-btn"
                    href="/blog#articles">View all articles ↗</a>
            </div><?php endif; ?>
            <?php if($pages>1): ?><nav class="ci-blog-pagination" aria-label="Blog pagination">
                <?php if($page>1): ?><a href="<?=ci_blog_e(ci_blog_list_url($q,$category,$page-1))?>#articles"
                    aria-label="Previous page">←</a><?php endif; ?>
                <?php for($i=1;$i<=$pages;$i++): ?><a href="<?=ci_blog_e(ci_blog_list_url($q,$category,$i))?>#articles"
                    <?=$i===$page?'aria-current="page"':''?>><?=$i?></a><?php endfor; ?>
                <?php if($page<$pages): ?><a href="<?=ci_blog_e(ci_blog_list_url($q,$category,$page+1))?>#articles"
                    aria-label="Next page">→</a><?php endif; ?></nav><?php endif; ?>
        </div>
    </section>
    <section class="ci-blog-topic-band">
        <div class="container">
            <div>
                <p class="ci-blog-kicker"><span></span> From insight to execution</p>
                <h2>Build with <em>the right team.</em></h2>
                <p>Explore the services behind our articles and how we can help you turn an idea into a digital product.
                </p>
            </div><a href="/service" class="ci-blog-btn">Explore our services ↗</a>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>