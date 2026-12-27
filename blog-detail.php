<?php
require_once __DIR__.'/includes/blog-data.php';
$slug = ci_blog_param('slug');
$posts = ci_blog_all(); $post = null;
if (ci_blog_valid_slug($slug)) foreach($posts as $p) if($p['slug']===$slug) { $post=$p; break; }
if (!$post) {
    http_response_code(404);
    $page_title='Article not found | Caron Infotech';
    include 'includes/header.php'; ?>
    <link rel="stylesheet" href="/assets/css/blog-v2.css?v=1">
    <main class="ci-blog"><section class="ci-blog-section"><div class="container ci-blog-empty"><h1>Article not found.</h1><p>Explore our latest perspectives instead.</p><a class="ci-blog-btn" href="/blog">Back to blog ↗</a></div></section></main>
    <?php include 'includes/footer.php'; exit;
}
$page_title=ci_blog_text($post['meta_title'] ?? '') ?: $post['title'].' | Caron Infotech';
$meta_description=ci_blog_text($post['meta_desc'] ?? '') ?: $post['excerpt'];
$canonical='https://caroninfotech.com'.ci_blog_url($slug);
if ($post['image']) $og_image='https://caroninfotech.com'.$post['image'];
$schema=[
 '@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post['title'],
 'description'=>$meta_description,'datePublished'=>$post['date'],'dateModified'=>$post['updated'],
 'author'=>['@type'=>'Organization','name'=>$post['author']],
 'publisher'=>['@type'=>'Organization','name'=>'Caron Infotech'],
 'mainEntityOfPage'=>['@type'=>'WebPage','@id'=>$canonical]
];
if ($post['image']) $schema['image']='https://caroninfotech.com'.$post['image'];
$related=ci_blog_related($post,$posts);
include 'includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/blog-v2.css?v=1">
<main class="ci-blog ci-blog-detail" data-ci-blog-detail>
 <div class="ci-blog-reading" aria-hidden="true"><span data-ci-blog-progress></span></div>
 <article itemscope itemtype="https://schema.org/BlogPosting">
 <header class="ci-blog-detail-head">
<div class="container">
  <a class="ci-blog-back" href="/blog">← All articles</a>
  <div class="ci-blog-detail-header-grid"><div><p class="ci-blog-kicker"><span></span> <?=ci_blog_e($post['category'])?></p><h1 itemprop="headline"><?=ci_blog_e($post['title'])?></h1><p class="ci-blog-detail-lead"><?=ci_blog_e($post['excerpt'])?></p>
  <div class="ci-blog-author"><span class="ci-blog-author-mark">C</span><div><strong><?=ci_blog_e($post['author'])?></strong><small><time datetime="<?=ci_blog_e($post['date'])?>" itemprop="datePublished"><?=ci_blog_e(ci_blog_display_date($post))?></time> · <?=$post['minutes']?> min read</small></div></div></div><div class="ci-blog-share"><span>Share article</span><div><a aria-label="Share on LinkedIn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?=rawurlencode($canonical)?>" rel="noopener noreferrer" target="_blank">in</a><a aria-label="Share on WhatsApp" href="https://wa.me/?text=<?=rawurlencode($post['title'].' '.$canonical)?>" rel="noopener noreferrer" target="_blank">WA</a>
  <button type="button" data-ci-blog-copy data-url="<?=ci_blog_e($canonical)?>" aria-label="Copy article link"><svg xmlns="http://www.w3.org/2000/svg"
     width="20"
     height="20"
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="1.8"
     stroke-linecap="round"
     stroke-linejoin="round"
     aria-hidden="true">
    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
    </svg>
  </button>
</div>
<small data-ci-blog-copy-status role="status"></small></div></div>
 </div></header>
 <?php if($post['image']): ?><div class="container"><figure class="ci-blog-detail-cover"><img src="<?=ci_blog_e($post['image'])?>" alt="<?=ci_blog_e(ci_blog_text($post['image_alt'] ?? '') ?: $post['title'])?>" itemprop="image" fetchpriority="high" width="1200" height="650"></figure></div><?php endif; ?>
 <section class="ci-blog-section ci-blog-article-section"><div class="container ci-blog-article-grid">
  <aside class="ci-blog-sidebar">
   <nav class="ci-blog-toc" data-ci-blog-toc hidden aria-label="In this article"><h2>In this article</h2><ol data-ci-blog-toc-list></ol></nav>
   <div class="ci-blog-sidebar-card"><p class="ci-blog-kicker"><span></span> Let's talk</p><h3>Have a product in mind?</h3><p>Discuss your next digital project with our team.</p><a href="/start-a-project" class="ci-blog-btn">Start a project ↗</a></div>
  </aside>
  <div class="ci-blog-article-main"><div class="ci-blog-prose" itemprop="articleBody" data-ci-blog-body><?= $post['content_html'] /* trusted, developer-maintained article markup */ ?></div>
  <?php if($post['tags']): ?><div class="ci-blog-article-tags"><strong>Topics</strong><div><?php foreach($post['tags'] as $tag): ?><a href="<?=ci_blog_e(ci_blog_list_url($tag))?>#articles"><?=ci_blog_e($tag)?></a><?php endforeach; ?></div></div><?php endif; ?>
  <div class="ci-blog-article-end"><span class="ci-blog-author-mark">C</span><div><strong><?=ci_blog_e($post['author'])?></strong><p>Insights from our design and engineering team.</p></div><a href="/blog" class="ci-blog-link">All articles ↗</a></div>
  </div>
 </div></section>
 </article>
 <?php if($related): ?><section class="ci-blog-section ci-blog-related"><div class="container"><div class="ci-blog-section-head"><div><p class="ci-blog-kicker"><span></span> Keep exploring</p><h2>Related <em>reading.</em></h2></div><a href="/blog" class="ci-blog-link">View all articles ↗</a></div><div class="ci-blog-grid"><?php foreach($related as $card) include __DIR__.'/includes/blog-card.php'; ?></div></div></section><?php endif; ?>
</main>
<script type="application/ld+json"><?=json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE)?></script>
<script src="/assets/js/blog-v2.js?v=1" defer></script>
<?php include 'includes/footer.php'; ?>
