<?php
$ciLink = ci_pf_link($p);
$ciLabels = ci_pf_categories();
$ciTitle = ci_pf_escape($p['title']);
$ciThumb = ci_pf_escape($p['thumb']);
$ciImage = ci_pf_escape($p['image']);
$ciCat = ci_pf_escape($ciLabels[$p['categories'][0] ?? ''] ?? 'Digital project');
?>
<article class="ci-pf-card" data-pf-card data-categories="<?= ci_pf_escape(implode(' ', $p['categories'])) ?>" data-search="<?= ci_pf_escape($p['title'].' '.($p['description'] ?? '').' '.implode(' ', array_map(static fn($c)=>$ciLabels[$c]??$c,$p['categories']))) ?>" <?= !empty($ciHidden) ? 'hidden' : '' ?>>
  <button class="ci-pf-cover" type="button" data-pf-preview="<?= $ciImage ?>" data-pf-title="<?= $ciTitle ?>" aria-label="Preview <?= $ciTitle ?>">
    <img src="<?= $ciThumb ?>" alt="<?= $ciTitle ?> project artwork" width="1000" height="625" <?= !empty($ciEager) ? 'loading="eager"' : 'loading="lazy"' ?> decoding="async">
    <span class="ci-pf-cover-action" aria-hidden="true">⤢</span>
  </button>
  <div class="ci-pf-card-body">
    <span class="ci-pf-category"><?= $ciCat ?></span>
    <h3><?= $ciTitle ?></h3>
    <p><?= ci_pf_escape($p['description'] ?? '') ?></p>
    <?php if ($ciLink): ?>
      <a class="ci-pf-card-link" href="<?= ci_pf_escape(ci_pf_detail($p)) ?>">View project <span aria-hidden="true">↗</span></a>
    <?php else: ?>
      <button class="ci-pf-card-link" type="button" data-pf-preview="<?= $ciImage ?>" data-pf-title="<?= $ciTitle ?>">View artwork <span aria-hidden="true">⤢</span></button>
    <?php endif; ?>
  </div>
</article>
