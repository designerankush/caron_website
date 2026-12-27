<?php // Expects $card from the trusted blog-data helper. ?>
<article class="ci-blog-card">
 <a class="ci-blog-media" href="<?=ci_blog_e(ci_blog_url($card['slug']))?>" aria-label="<?=ci_blog_e($card['title'])?>">
  <?php if($card['image']): ?><img src="<?=ci_blog_e($card['image'])?>" alt="<?=ci_blog_e(ci_blog_text($card['image_alt'] ?? '') ?: $card['title'])?>" loading="lazy" decoding="async" width="640" height="360"><?php else: ?><span class="ci-blog-image-fallback"><?=ci_blog_e($card['category'])?></span><?php endif; ?>
 </a>
 <div class="ci-blog-card-body">
  <div class="ci-blog-meta"><a class="ci-blog-category" href="<?=ci_blog_e(ci_blog_list_url('', $card['category']))?>"><?=ci_blog_e($card['category'])?></a><span><?=ci_blog_e(ci_blog_display_date($card))?> · <?=$card['minutes']?> min read</span></div>
  <h3><a href="<?=ci_blog_e(ci_blog_url($card['slug']))?>"><?=ci_blog_e($card['title'])?></a></h3>
  <p><?=ci_blog_e($card['excerpt'])?></p>
  <a class="ci-blog-link" href="<?=ci_blog_e(ci_blog_url($card['slug']))?>">Read article <span aria-hidden="true">↗</span></a>
 </div>
</article>
