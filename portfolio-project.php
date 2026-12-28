<?php
  require_once __DIR__.'/includes/portfolio-data.php';
  $slug = $_GET['slug'] ?? '';
  $projects = ci_pf_projects();
  $project = null;
  $index = 0;
  foreach ($projects as $i=>$item) {
      if (is_string($slug) && $item['slug'] === $slug) { $project=$item; $index=$i; break; }
  }
  if (!$project) {
      http_response_code(404);
      $page_title='Project not found | Caron Infotech';
      include __DIR__.'/includes/header.php';
      echo '<main class="container" style="padding:140px 0"><h1>Project not found</h1><a href="/portfolio">Back to portfolio</a></main>';
      include __DIR__.'/includes/footer.php'; exit;
  }
  $extraFile=__DIR__.'/data/portfolio-details.json';
  $extra=is_file($extraFile)?json_decode(file_get_contents($extraFile),true):[];
  $detail=is_array($extra)&&is_array($extra[$slug]??null)?$extra[$slug]:[];
  $e='ci_pf_escape';
  $labels=ci_pf_categories();
  $disciplines=array_values(array_map(static fn($c)=>$labels[$c]??$c,$project['categories']));
  $link=ci_pf_link($project);
  $caseStudy=preg_match('/^[a-z0-9-]+-case-study\.php$/D', $link) ? $link : '';
  // Prefer a dedicated website URL, then fall back to the existing listing link.
  $websiteUrl='';
  foreach ([$detail['website_url']??null, $project['website_url']??null, $project['link']??null] as $candidate) {
      if (!is_string($candidate)) continue;
      $candidate=trim($candidate);
      if (!filter_var($candidate, FILTER_VALIDATE_URL)) continue;
      $parts=parse_url($candidate);
      if (!is_array($parts) || !in_array(strtolower($parts['scheme']??''), ['http','https'], true)
          || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) continue;
      $websiteUrl=$candidate;
      break;
  }
  $title=$project['title'];
  $headline=$detail['headline']??'';
  $overview=$detail['overview']??'';
  $features=is_array($detail['features']??null)?$detail['features']:[];
  $tech=is_array($detail['technologies']??null)?$detail['technologies']:[];
  $gallery=array_values(array_filter(is_array($detail['gallery']??null)?$detail['gallery']:[],static function($item){
      return is_array($item)&&is_string($item['image']??null)&&preg_match('~^assets/img/[a-zA-Z0-9_ /.-]+\.(?:jpg|jpeg|png|webp)$~iD',$item['image'])&&!str_contains($item['image'],'..');
  }));
  $previous=$projects[($index-1+count($projects))%count($projects)];
  $next=$projects[($index+1)%count($projects)];
  $related=array_filter($projects,static fn($p)=>$p['slug']!==$slug);
  usort($related,static fn($a,$b)=>count(array_intersect($b['categories'],$project['categories']))<=>count(array_intersect($a['categories'],$project['categories'])));
  $related=array_slice($related,0,3);
  
  // Dynamic portfolio SEO
  $page_title = !empty($detail['meta_title'])
  ? $detail['meta_title']
  : $title . ' | Caron Infotech Portfolio';

  $meta_description = !empty($detail['meta_description'])
  ? $detail['meta_description']
  : ($project['description'] ?? $headline);

  // Project-specific canonical URL
  $canonical = 'https://caroninfotech.com'
  . ci_pf_detail($project);

  $og_image='https://caroninfotech.com/'.ltrim($project['thumb'],'/');
  include __DIR__.'/includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/portfolio.css">
<link rel="stylesheet" href="/assets/css/portfolio-detail.css">

<main class="ci-pf ci-pf-detail ci-project">
  <section class="ci-project-hero">
    <div class="container">

      <nav class="bread__crumb" aria-label="Breadcrumb">
        <a href="/">Home</a>
        <span>/</span>
        <a href="/portfolio">Portfolio</a><span>/</span>
        <span aria-current="page"><?= $e($title) ?></span>
      </nav>

      <div class="ci-project-intro">
        <div><p class="ci-project-category"><?= $e(implode(' / ',$disciplines)) ?></p><h1><?= $e($title) ?><span>.</span></h1><?php if($headline): ?><p class="ci-project-lead"><?= $e($headline) ?></p><?php endif; ?></div>
        <div class="ci-project-intro-side">
          <?php if ($websiteUrl): ?>
            <a class="ci-project-visit" href="<?= $e($websiteUrl) ?>" target="_blank" rel="noopener noreferrer">Visit live website <span aria-hidden="true">↗</span></a>
          <?php endif; ?>
          <?php if ($caseStudy): ?>
            <a class="<?= $websiteUrl ? 'ci-project-back' : 'ci-project-visit' ?>" href="/<?= $e($caseStudy) ?>">Read full case study <span aria-hidden="true">↗</span></a>
          <?php endif; ?>
          <a class="ci-project-back" href="/portfolio">← All projects</a>
        </div>
      </div>
      <figure class="ci-project-showcase">
        <button type="button" class="ci-pf-detail-image ci-project-art" data-pf-preview="<?= $e($project['image']) ?>" data-pf-title="<?= $e($title) ?>"><img src="<?= $e($project['image']) ?>" alt="<?= $e($title) ?> project showcase"><span>Expand image ⤢</span></button>
        <figcaption><span><?= $e($title) ?></span><span>Project showcase</span></figcaption>
      </figure>
    </div>
  </section>

  <section class="ci-project-story container">
    <div class="ci-project-story-main">
      <h2>About the project<span>.</span></h2>
      <p><?= $e($overview?:($project['description']??$headline)) ?></p>
      <?php if(!empty($detail['objective'])): ?><div class="ci-project-objective"><h3>The objective</h3><p><?= $e($detail['objective']) ?></p></div><?php endif; ?>
      <?php if($features): ?><div class="ci-project-features"><h3>Key features</h3><div class="ci-project-feature-grid"><?php foreach($features as $feature): ?><article><span aria-hidden="true">✓</span><h4><?= $e($feature['title']??'') ?></h4><?php if (!empty($feature['description'])): ?><p><?= $e($feature['description']) ?></p><?php endif; ?></article><?php endforeach; ?></div></div><?php endif; ?>
    </div>
    <aside class="ci-project-facts" aria-label="Project information">
      <h3>Project information</h3>
      <dl>
        <div><dt>Project</dt><dd><?= $e($title) ?></dd></div>
        <?php if ($websiteUrl): ?>
          <div>
            <dt>Live website</dt>
            <dd><a href="<?= $e($websiteUrl) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--project-accent);overflow-wrap:anywhere"><?= $e($websiteUrl) ?> <span aria-hidden="true">↗</span></a></dd>
          </div>
        <?php endif; ?>
        <?php foreach(['industry'=>'Industry','platform'=>'Platform','duration'=>'Duration'] as $key=>$label):if(!empty($detail[$key])): ?><div><dt><?= $label ?></dt><dd><?= $e($detail[$key]) ?></dd></div><?php endif;endforeach; ?>
        <div><dt>Disciplines</dt><dd class="ci-project-tags"><?php foreach($disciplines as $d): ?><span><?= $e($d) ?></span><?php endforeach; ?></dd></div>
        <?php if($tech): ?><div><dt>Technology stack</dt><dd class="ci-project-tags"><?php foreach($tech as $t): ?><span><?= $e($t) ?></span><?php endforeach; ?></dd></div><?php endif; ?>
      </dl>
      <a class="ci-project-text-link" href="/start-a-project">Discuss a similar project <span>↗</span></a>
    </aside>
  </section>

  <?php if($gallery): ?>
    <section class="ci-project-gallery container">
      <div class="ci-project-section-heading">
        <h2>A closer look<span>.</span></h2><p>Explore the project screens in detail.</p>
      </div>
      <div class="ci-project-gallery-grid">
        <?php foreach($gallery as $item): ?>
          <figure><button type="button" class="ci-pf-detail-image ci-project-gallery-image" data-pf-preview="<?= $e($item['image']) ?>" data-pf-title="<?= $e($title.' — '.($item['caption']??'Project screen')) ?>"><img src="<?= $e($item['image']) ?>" loading="lazy" decoding="async" alt="<?= $e($item['caption']??$title) ?>"><span>⤢</span></button><figcaption><?= $e($item['caption']??'Project screen') ?></figcaption></figure><?php endforeach; ?>
      </div>
    </section>

  <?php endif; ?>
  <?php if($related): ?>
    <section class="ci-project-related container"><div class="ci-project-section-heading"><h2>Related work<span>.</span></h2><a class="ci-project-text-link" href="/portfolio">All projects ↗</a></div><div class="ci-project-related-grid"><?php foreach($related as $p): ?><article><a href="<?= $e(ci_pf_detail($p)) ?>"><div class="ci-project-related-art"><img src="<?= $e($p['thumb']) ?>" alt="<?= $e($p['title']) ?>" loading="lazy"><span>↗</span></div><div class="ci-project-related-info"><span><?= $e($labels[$p['categories'][0]]??'Project') ?></span><h3><?= $e($p['title']) ?></h3></div></a></article><?php endforeach; ?></div>
    </section>
  <?php endif; ?>
  <?php if(count($projects)>1): ?>
    <section class="ci-project-nav container" aria-label="Project navigation">
      <a href="<?= $e(ci_pf_detail($previous)) ?>"><span aria-hidden="true" class="ci-project-nav-arrow">←</span><div><small>Previous project</small><strong><?= $e($previous['title']) ?></strong></div></a><a href="<?= $e(ci_pf_detail($next)) ?>"><div><small>Next project</small><strong><?= $e($next['title']) ?></strong></div><span aria-hidden="true" class="ci-project-nav-arrow">→</span></a>
    </section>
  <?php endif; ?>
</main>

<script src="/assets/js/portfolio.js" defer></script>
<?php include __DIR__.'/includes/footer.php'; ?>
