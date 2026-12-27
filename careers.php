<?php
$jobs = require __DIR__ . '/data/jobs.php';
function cr_e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function cr_param($key) { return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : ''; }
$q = cr_param('q');
$filters = ['dept'=>cr_param('dept'), 'loc'=>cr_param('loc'), 'type'=>cr_param('type'), 'exp'=>cr_param('exp')];
$fields = ['dept'=>['department_code','department','Department'], 'loc'=>['location_code','location','Location'], 'type'=>['type_code','type','Employment'], 'exp'=>['exp_code','experience','Experience']];
$options = [];
foreach ($fields as $key=>$f) {
    foreach ($jobs as $j) $options[$key][$j[$f[0]]] = $j[$f[1]];
    if ($filters[$key] !== '' && !isset($options[$key][$filters[$key]])) $filters[$key] = '';
}
function cr_matches($j, $q, $filters, $fields) {
    $hay = strtolower($j['title'].' '.$j['intro'].' '.$j['about_role'].' '.implode(' ', $j['tags']).' '.$j['department'].' '.$j['location']);
    if ($q !== '' && strpos($hay, strtolower($q)) === false) return false;
    foreach ($filters as $key=>$value) if ($value !== '' && $j[$fields[$key][0]] !== $value) return false;
    return true;
}
$visible = array_filter($jobs, function($j) use ($q,$filters,$fields) { return cr_matches($j,$q,$filters,$fields); });
$page_title = 'Careers at Caron Infotech | Explore Open Roles';
$meta_description = 'Explore software engineering and product design opportunities at Caron Infotech. Find a role and apply with your resume.';
include 'includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/careers-v2.css?v=1">
<main class="cr-page" id="cr-careers">
<section class="cr-hero">
 <div class="container cr-hero-grid">
  <div>
   <p class="cr-kicker"><span></span> Careers at Caron Infotech</p>
   <h1>Build what matters.<br><em>Grow with purpose.</em></h1>
   <p class="cr-lead">Join a team that brings ambitious ideas to life through thoughtful design, modern technology and real-world problem solving.</p>
   <div class="cr-actions"><a class="cr-btn cr-primary" href="#open-roles">Explore open roles <span>↓</span></a><a class="cr-btn cr-text" href="#life-at-caron">Life at Caron ↗</a></div>
  </div>
  <div class="cr-hero-panel">
   <div class="cr-panel-top"><span><i class="cr-dot"></i> Current opportunities</span><span>↗</span></div>
   <div class="cr-hero-count"><strong><?= count($jobs) ?></strong><p>Open<br>positions</p></div>
   <div class="cr-team-list">
    <?php foreach (($options['dept'] ?? []) as $code=>$label): $n = count(array_filter($jobs,function($j)use($code){return $j['department_code']===$code;})); ?>
    <a href="/careers?dept=<?=cr_e($code)?>#open-roles"><span class="cr-team-icon"><?= $code==='design'?'✦':'&lt;/&gt;' ?></span><span><?=cr_e($label)?><small><?= $n ?> <?= $n===1?'role':'roles' ?></small></span><span>↗</span></a>
    <?php endforeach; ?>
   </div>
   <div class="cr-panel-foot"> <span>Mohali · Remote opportunities</span><span class="cr-dot"></span></div>
  </div>
 </div>
</section>
<section class="cr-section" id="open-roles">
 <div class="container">
  <div class="cr-heading"><div><p class="cr-kicker"><span></span> Find your next role</p><h2>Open <em>opportunities.</em></h2></div><p>Find the opportunity that aligns with your skills, experience and interests.</p></div>
  <div class="cr-jobs-layout">
   <aside class="cr-filter">
    <div class="cr-filter-head"><h3>Filter roles</h3><a href="/careers#open-roles" data-cr-clear>Reset</a></div>
    <form method="get" action="/careers#open-roles" data-cr-filter>
     <label for="cr-search">Search</label><input id="cr-search" type="search" name="q" value="<?=cr_e($q)?>" placeholder="Job title, skill…">
     <?php foreach($fields as $key=>$f): ?>
      <label for="cr-<?=cr_e($key)?>"><?=cr_e($f[2])?></label><select id="cr-<?=cr_e($key)?>" name="<?=cr_e($key)?>"><option value="">All <?=cr_e(strtolower($f[2]))?></option>
      <?php foreach(($options[$key]??[]) as $value=>$label): ?><option value="<?=cr_e($value)?>" <?= $filters[$key]===$value?'selected':'' ?>><?=cr_e($label)?></option><?php endforeach; ?></select>
     <?php endforeach; ?>
     <noscript><button class="cr-btn cr-primary" type="submit">Filter roles</button></noscript>
    </form>
   </aside>
   <div class="cr-results">
    <div class="cr-results-head"><p aria-live="polite" data-cr-count><strong><?=count($visible)?></strong> <?=count($visible)===1?'position':'positions'?> available</p><span>Explore all teams</span></div>
    <?php foreach($jobs as $j): $url='/career?slug='.rawurlencode($j['slug']); ?>
     <article class="cr-job" data-cr-job data-dept="<?=cr_e($j['department_code'])?>" data-loc="<?=cr_e($j['location_code'])?>" data-type="<?=cr_e($j['type_code'])?>" data-exp="<?=cr_e($j['exp_code'])?>" data-search="<?=cr_e($j['title'].' '.$j['intro'].' '.$j['about_role'].' '.implode(' ',$j['tags']).' '.$j['department'].' '.$j['location'])?>" <?=cr_matches($j,$q,$filters,$fields)?'':'hidden'?>>
      <div class="cr-job-top"><span class="cr-team-icon"><?= $j['department_code']==='design'?'✦':'&lt;/&gt;' ?></span><span class="cr-dept"><?=cr_e($j['department'])?></span><a class="cr-round" href="<?=cr_e($url)?>" aria-label="View <?=cr_e($j['title'])?>">↗</a></div>
      <h3><a href="<?=cr_e($url)?>"><?=cr_e($j['title'])?></a></h3>
      <div class="cr-meta"><span><?=cr_e($j['location'])?></span><span><?=cr_e($j['type'])?></span><span><?=cr_e($j['experience'])?></span></div>
      <p><?=cr_e($j['intro'])?></p>
      <div class="cr-job-bottom"><div class="cr-tags"><?php foreach($j['tags'] as $tag): ?><span><?=cr_e($tag)?></span><?php endforeach; ?></div><a class="cr-arrow-link" href="<?=cr_e($url)?>">View role ↗</a></div>
     </article>
    <?php endforeach; ?>
    <div class="cr-empty" data-cr-empty <?=count($visible)?'hidden':''?>><h3>No matching roles</h3><p>Try another keyword or reset your filters.</p><a href="/careers#open-roles" data-cr-clear class="cr-arrow-link">Clear filters ↗</a></div>
   </div>
  </div>
 </div>
</section>
<section class="cr-section cr-values" id="life-at-caron"><div class="container">
 <div class="cr-heading"><div><p class="cr-kicker"><span></span> Life at Caron</p><h2>Make good work.<br><em>Become better at it.</em></h2></div><p>Our work spans web products, SaaS, mobile applications and digital experiences. Bring curiosity, craftsmanship and a willingness to collaborate.</p></div>
 <div class="cr-value-grid">
  <article><span class="cr-value-symbol">↗</span><h3>Meaningful challenges</h3><p>Work on practical problems across industries and build solutions with a clear purpose.</p></article>
  <article><span class="cr-value-symbol">⌘</span><h3>Cross-functional thinking</h3><p>Connect design, development and delivery through shared decisions and open collaboration.</p></article>
  <article><span class="cr-value-symbol">◎</span><h3>Keep learning</h3><p>Stay curious about technology, improve your craft and bring fresh ideas to the table.</p></article>
 </div>
</div></section>
<section class="cr-section"><div class="container">
 <div class="cr-heading"><div><p class="cr-kicker"><span></span> Applying at Caron</p><h2>Take the <em>next step.</em></h2></div><p>Prepare your resume, relevant projects and examples of your work before applying.</p></div>
 <div class="cr-steps"><article><span>01</span><h3>Choose your role</h3><p>Review the responsibilities and requirements.</p></article><article><span>02</span><h3>Share your work</h3><p>Submit a resume and relevant portfolio or profile.</p></article><article><span>03</span><h3>Stay connected</h3><p>Our hiring team can contact shortlisted candidates to discuss next steps.</p></article></div>
 <div class="cr-contact"><div><h3>Don't see a role that fits?</h3><p>Get in touch with our hiring team about future opportunities.</p></div><a href="mailto:hr@caroninfotech.com" class="cr-btn cr-outline">Contact HR ↗</a></div>
</div></section>
</main>
<script src="/assets/js/careers-v2.js?v=1" defer></script>
<?php include 'includes/footer.php'; ?>
