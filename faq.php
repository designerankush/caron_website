<?php
$loadTurnstile = true;
include 'includes/header.php';

$faqCategories = require __DIR__ . '/data/faqs.php';
$faqEsc = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$faqTotal = 0;
$faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faqCategories as $cat) {
    foreach ($cat['items'] as $item) {
        $faqTotal++;
        $faqSchema['mainEntity'][] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]
        ];
    }
}
?>
<link rel="stylesheet" href="/assets/css/faq-page.css">

<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>

<main class="ci-faq">
  <section class="ci-faq__hero" aria-labelledby="ci-faq-title">
    <div class="container ci-faq__hero-grid">
      <div>
        <nav class="bread__crumb" aria-label="Breadcrumb">
          <a href="/">Home</a><span aria-hidden="true">/</span>
          <span aria-current="page">FAQ</span>
        </nav>
        <div class="ci-faq__eyebrow">Frequently asked questions</div>
        <h1 id="ci-faq-title">Good questions.<br><span>Clear answers.</span></h1>
        <p class="ci-faq__lead">Planning your next digital product? Get the answers you need about software development, project costs, our process and what happens after launch.</p>
        <div class="ci-faq__search" hidden>
          <label for="ci-faq-search">Search our FAQs</label>
          <div class="ci-faq__search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
            <input id="ci-faq-search" type="search" placeholder="Try “pricing”, “AI” or “source code”" autocomplete="off">
            <button type="button" data-faq-clear hidden>Clear</button>
          </div>
        </div>
      </div>
      <aside class="ci-faq__hero-card" aria-labelledby="ci-faq-popular">
        <div class="ci-faq__eyebrow">Start here</div>
        <h2 id="ci-faq-popular">What would you like to know?</h2>
        <p>Explore the topics that matter most when choosing your development partner.</p>
        <div class="ci-faq__quick">
          <a href="#pricing-faqs" data-faq-filter="pricing-faqs">Project costs and estimates <span aria-hidden="true">↗</span></a>
          <a href="#project-delivery-faqs" data-faq-filter="project-delivery-faqs">Development process and timelines <span aria-hidden="true">↗</span></a>
          <a href="#documentation-faqs" data-faq-filter="documentation-faqs">Source code and confidentiality <span aria-hidden="true">↗</span></a>
          <a href="#hosting-support" data-faq-filter="hosting-support">Hosting and ongoing support <span aria-hidden="true">↗</span></a>
        </div>
      </aside>
    </div>
  </section>
  <div class="container ci-faq__layout">
    <aside class="ci-faq__side">
      <h2 id="ci-faq-topics">Browse by topic</h2>
      <nav class="ci-faq__nav" aria-labelledby="ci-faq-topics">
        <a href="#ci-faq-list" data-faq-filter="all" aria-current="true"><span>All questions</span><small><?= $faqTotal ?></small></a>
        <?php foreach ($faqCategories as $cat): ?>
        <a href="#<?= $faqEsc($cat['slug']) ?>" data-faq-filter="<?= $faqEsc($cat['slug']) ?>"><span><?= $faqEsc($cat['title']) ?></span><small><?= count($cat['items']) ?></small></a>
        <?php endforeach; ?>
      </nav>
      <div class="ci-faq__help">
        <h3>Still have questions?</h3>
        <p>Tell us what you're planning. We'll help you figure out the right next step.</p>
        <a class="ci-faq__link" href="/contact">Talk to our team <span aria-hidden="true">↗</span></a>
      </div>
    </aside>
    <div id="ci-faq-list" class="ci-faq__list">
      <div class="ci-faq__result"><span data-faq-result role="status" aria-live="polite"><?= $faqTotal ?> questions · All topics</span><a href="/contact">Ask a question <span aria-hidden="true">↗</span></a></div>
      <?php foreach ($faqCategories as $categoryIndex => $cat): ?>
      <section class="ci-faq__group" id="<?= $faqEsc($cat['slug']) ?>" data-faq-group="<?= $faqEsc($cat['slug']) ?>" aria-labelledby="<?= $faqEsc($cat['slug']) ?>-title">
        <div class="ci-faq__group-head">
          <div><h2 id="<?= $faqEsc($cat['slug']) ?>-title"><?= $faqEsc($cat['title']) ?></h2><p><?= $faqEsc($cat['intro']) ?></p></div>
          <span class="ci-faq__count" data-faq-count><?= count($cat['items']) ?> questions</span>
        </div>
        <?php foreach ($cat['items'] as $itemIndex => $item): ?>
        <details class="ci-faq__item" data-faq-item<?= $categoryIndex === 0 && $itemIndex === 0 ? ' open' : '' ?>>
          <summary><?= $faqEsc($item['q']) ?><span class="ci-faq__toggle" aria-hidden="true"></span></summary>
          <div class="ci-faq__answer"><p><?= $faqEsc($item['a']) ?></p></div>
        </details>
        <?php endforeach; ?>
      </section>
      <?php endforeach; ?>
      <div data-faq-empty class="ci-faq__empty" hidden>
        <h2>No matching questions</h2>
        <p>Try another keyword or browse all questions.</p>
        <button type="button" data-faq-reset>Show all questions</button>
      </div>
    </div>
  </div>
</main>

<script src="/assets/js/faq-page.js" defer></script>

<?php include 'includes/footer.php'; ?>