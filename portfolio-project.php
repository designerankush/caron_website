<?php
require_once __DIR__.'/includes/portfolio-data.php';
$slug=$_GET['slug']??'';
$projects=ci_pf_projects();
$project=null;
foreach($projects as $item){if(is_string($slug)&&$item['slug']===$slug&&ci_pf_link($item)){ $project=$item;break; }}
if(!$project){http_response_code(404);$page_title='Project not found | Caron Infotech';include __DIR__.'/includes/header.php';echo '<main class="container" style="padding:140px 0"><h1>Project not found</h1><a href="/portfolio">Back to portfolio</a></main>';include __DIR__.'/includes/footer.php';exit;}
$page_title=$project['title'].' | Caron Infotech Portfolio';
$meta_description=$project['description']??'Explore this project by Caron Infotech.';
$og_image='https://caroninfotech.com/'.ltrim($project['thumb'],'/');
$labels=ci_pf_categories();$link=ci_pf_link($project);$external=str_starts_with($link,'https://');
$related=array_values(array_filter($projects,static fn($p)=>$p['slug']!==$project['slug']&&count(array_intersect($p['categories'],$project['categories']))>0));
include __DIR__.'/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/portfolio-v2.css">
<main class="ci-pf ci-pf-detail">
  <section class="ci-pf-detail-head container">
    <nav class="ci-pf-crumb" aria-label="Breadcrumb"><a href="/portfolio">Portfolio</a><span>/</span><span><?= ci_pf_escape($project['title']) ?></span></nav>
    <div class="ci-pf-detail-intro"><div><span class="ci-pf-kicker"><?= ci_pf_escape($labels[$project['categories'][0]]??'Project showcase') ?></span><h1><?= ci_pf_escape($project['title']) ?></h1><p><?= ci_pf_escape($meta_description) ?></p></div><a class="ci-pf-primary" href="<?= ci_pf_escape($link) ?>" <?= $external?'target="_blank" rel="noopener noreferrer"':'' ?>><?= $external?'Visit project website':'Read case study' ?> ↗</a></div>
    <button class="ci-pf-detail-image" type="button" data-pf-preview="<?= ci_pf_escape($project['image']) ?>" data-pf-title="<?= ci_pf_escape($project['title']) ?>"><img src="<?= ci_pf_escape($project['image']) ?>" alt="<?= ci_pf_escape($project['title']) ?> project artwork"><span>Expand image ⤢</span></button>
  </section>
  <section class="ci-pf-overview container"><div><span class="ci-pf-kicker">Project overview</span><h2>About the project.</h2><p><?= ci_pf_escape($meta_description) ?></p></div><aside><h3>Project disciplines</h3><div class="ci-pf-tags"><?php foreach($project['categories'] as $c): ?><span><?= ci_pf_escape($labels[$c]??$c) ?></span><?php endforeach; ?></div><a href="/start-a-project" class="ci-pf-text-link">Discuss a similar project ↗</a></aside></section>
  <?php if($related): ?><section class="ci-pf-gallery container"><div class="ci-pf-gallery-head"><h2>Explore related work.</h2><a href="/portfolio" class="ci-pf-text-link">All projects ↗</a></div><div class="ci-pf-grid"><?php foreach(array_slice($related,0,4) as $p):$ciHidden=false;$ciEager=false;include __DIR__.'/includes/portfolio-card.php';endforeach; ?></div></section><?php endif; ?>
</main>
<script src="/assets/js/portfolio-v2.js" defer></script>
<?php include __DIR__.'/includes/footer.php'; ?>
