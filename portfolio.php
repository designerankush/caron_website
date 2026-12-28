<?php
  require_once __DIR__ . '/includes/portfolio-data.php';
  $ciProjects=ci_pf_projects();
  $ciCategories=ci_pf_categories();
  $page_title='Selected Work & Portfolio | Caron Infotech';
  $meta_description='Explore our selected Shopify, web, mobile, SaaS, game, blockchain and UI/UX development projects.';
  include __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/portfolio.css">

<main class="ci-pf" data-pf-gallery>

  <section class="ci-pf-hero">
    <div class="container">
      <nav class="bread__crumb" aria-label="Breadcrumb">
        <a href="/">Home</a><span>/</span>
        <span aria-current="page">Portfolio</span>
      </nav>
      <div class="ci-pf-hero-grid">
        <div>
          <span class="ci-pf-kicker">Selected work</span>
          <h1>Good ideas.<br><em>Great digital work.</em></h1>
        </div>
        <div class="ci-pf-hero-copy"><p>From immersive apps and scalable platforms to commerce experiences. Explore the digital products and interfaces we've helped bring to life.</p><a href="/start-a-project" class="ci-pf-text-link">Let's discuss your project <span aria-hidden="true">↗</span></a></div>
      </div>
      <div class="ci-pf-hero-foot">
        <span><b><?= count($ciProjects) ?></b> project showcases</span>
        <a href="#portfolio-gallery">Explore our work <span aria-hidden="true">↓</span></a>
      </div>
    </div>
  </section>

  <section class="ci-pf-gallery container" id="portfolio-gallery" aria-labelledby="ci-pf-title">
    <div class="ci-pf-gallery-head">
      <div>
        <h2 id="ci-pf-title">Projects across industries.</h2>
        <p>Find work relevant to your business, technology or idea.</p>
      </div>
      <label class="ci-pf-search">
        <span aria-hidden="true">⌕</span>
        <input type="search" placeholder="Search projects..." aria-label="Search projects" data-pf-search>
      </label>
    </div>

    <div class="ci-pf-filters" role="group" aria-label="Filter projects">
      <?php foreach($ciCategories as $key=>$name): $count=$key==='all'?count($ciProjects):count(array_filter($ciProjects,static fn($p)=>in_array($key,$p['categories'],true))); ?>
        <button type="button" data-pf-filter="<?= ci_pf_escape($key) ?>" aria-pressed="<?= $key==='all'?'true':'false' ?>"><?= ci_pf_escape($name) ?> <small><?= $count ?></small></button>
      <?php endforeach; ?>
    </div>
    <div class="ci-pf-resultbar">
      <span role="status" data-pf-count>Showing <?= min(16,count($ciProjects)) ?> of <?= count($ciProjects) ?> projects</span>
      <span>Selected portfolio</span>
    </div>
    <div class="ci-pf-grid" data-pf-grid>
      <?php foreach($ciProjects as $i=>$p): $ciHidden=$i>=16;$ciEager=$i<4;include __DIR__.'/includes/portfolio-card.php';endforeach; ?>
    </div>
    <div class="ci-pf-empty" data-pf-empty hidden>
      <h3>No matching projects</h3>
      <p>Try another category or search term.</p>
      <button type="button" data-pf-clear>Clear filters</button>
    </div>
    <div class="ci-pf-more">
      <span data-pf-progress aria-hidden="true"></span>
      <button type="button" data-pf-more <?= count($ciProjects)<=16?'hidden':'' ?>>Load more projects <span aria-hidden="true">↓</span>
      </button>
    </div>
    
    <noscript><style>.ci-pf-card[hidden]{display:flex!important}.ci-pf-filters,.ci-pf-search,.ci-pf-more{display:none}</style><p>All projects are displayed when JavaScript is disabled.</p></noscript>
  </section>
</main>

<script src="/assets/js/portfolio.js" defer></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
