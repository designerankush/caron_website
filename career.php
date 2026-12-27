<?php
    $jobs = require __DIR__ . '/data/jobs.php';
    $slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
    $job = null;
    foreach ($jobs as $j) if ($j['slug'] === $slug) { $job = $j; break; }
    if (!$job) { header('Location: /careers'); exit; }
    function cr_e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
    $page_title = $job['title'].' | Careers at Caron Infotech';
    $meta_description = $job['intro'].' Explore the requirements and apply at Caron Infotech.';
    $status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
    include 'includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/careers-v2.css">

<main class="cr-page cr-detail">
    <section class="cr-detail-hero">
        <div class="container">
            <a class="cr-back" href="/careers#open-roles">← All open roles</a>
            <div class="cr-detail-top">
                <div><p class="cr-kicker"><span></span> <?=cr_e($job['department'])?> · Career opportunity</p><h1><?=cr_e($job['title'])?></h1><p class="cr-lead"><?=cr_e($job['intro'])?></p><div class="cr-meta"><span><?=cr_e($job['location'])?></span><span><?=cr_e($job['type'])?></span><span><?=cr_e($job['experience'])?></span></div></div><a class="cr-btn cr-primary" href="#apply">Apply for this role ↗</a>
            </div>
        </div>
    </section>

    <section class="cr-section cr-detail-body">
        <div class="container cr-detail-grid">
            <div class="cr-description">
                <div class="cr-role-facts">
                    <div><small>Department</small><strong><?=cr_e($job['department'])?></strong></div><div><small>Location</small><strong><?=cr_e($job['location'])?></strong></div><div><small>Employment</small><strong><?=cr_e($job['type'])?></strong></div><div><small>Experience</small><strong><?=cr_e($job['experience'])?></strong></div>
                </div>
                <section class="cr-detail-block"><p class="cr-kicker"><span></span> The opportunity</p><h2>About the role</h2><p><?=cr_e($job['about_role'])?></p>
                </section>
                <section class="cr-detail-block"><h2>What you'll do</h2><ul class="cr-checklist"><?php foreach($job['responsibilities'] as $item): ?><li><?=cr_e($item)?></li><?php endforeach; ?></ul>
                </section>
                <section class="cr-detail-block"><h2>What you'll bring</h2><ul class="cr-checklist"><?php foreach($job['requirements'] as $item): ?><li><?=cr_e($item)?></li><?php endforeach; ?></ul>
                </section>
                <section class="cr-detail-block"><h2>Skills &amp; tools</h2><div class="cr-tags"><?php foreach($job['tags'] as $tag): ?><span><?=cr_e($tag)?></span><?php endforeach; ?></div>
                </section>
                <section class="cr-prep"><h3>Before you apply</h3><p>Prepare an up-to-date resume, a link to relevant work if available, and a short introduction explaining why this role interests you.</p><a href="#apply" class="cr-arrow-link">Start application ↗</a>
                </section>
            </div>

            <aside class="cr-apply" id="apply">
            <div class="cr-apply-head"><p class="cr-kicker"><span></span> Apply online</p><h2>Let's meet you.</h2><p>Tell us a little about yourself and share your resume.</p></div>
            <?php if($status==='success'||$status==='error'): ?><div class="cr-notice <?= $status==='success'?'cr-success':'cr-error' ?>" role="<?= $status==='success'?'status':'alert' ?>" data-cr-status="<?=cr_e($status)?>"><?= $status==='success'?'Thank you! Your application has been submitted to our hiring team.':'We could not submit your application. Please try again or contact HR directly.' ?></div><?php endif; ?>
            <form action="/careers_apply.php" method="post" enctype="multipart/form-data" id="apply-form" data-cr-apply>
            <input type="hidden" name="job_id" value="<?=cr_e($job['id'])?>"><input type="hidden" name="job_title" value="<?=cr_e($job['title'])?>">
            <label for="cr-name">Full name <span>*</span></label><input id="cr-name" type="text" name="full_name" minlength="3" maxlength="100" autocomplete="name" placeholder="Your full name" required>
            <label for="cr-email">Email <span>*</span></label><input id="cr-email" type="email" name="email" autocomplete="email" maxlength="254" placeholder="you@example.com" required>
            <label for="cr-phone">Phone <span>*</span></label><input id="cr-phone" type="tel" name="phone" autocomplete="tel" pattern="[0-9+\- ]{10,15}" placeholder="+91 98765 43210" required>
            <label for="cr-url">Portfolio / LinkedIn <small>(optional)</small></label><input id="cr-url" type="url" name="profile_url" placeholder="https://">
            <label for="cr-resume">Resume <span>*</span></label><div class="cr-upload"><span class="cr-upload-icon">↑</span><label for="cr-resume"><strong data-cr-filename>Choose your resume</strong><small>PDF, DOC, DOCX · up to 5 MB</small></label><input id="cr-resume" type="file" name="resume" accept=".pdf,.doc,.docx" required></div>
            <p class="cr-file-error" data-cr-file-error role="alert" hidden></p>
            <label for="cr-message">Message <span>*</span></label><textarea id="cr-message" name="message" minlength="20" rows="4" placeholder="Tell us about your experience and interest in this role." required></textarea>
            <!-- Cloudflare Turnstile: shared footer loads the API. -->
            <div class="cr-captcha">
                <div id="ci-career-captcha" class="cf-turnstile"
                    data-sitekey="0x4AAAAAAHC3kqFP3UUf5dbC"
                    data-theme="dark" data-size="flexible"
                    data-action="career" data-refresh-expired="auto"></div>
                <p class="cr-file-error" data-cr-captcha-error role="alert" tabindex="-1" hidden></p>
            </div>
            <button class="cr-btn cr-primary cr-submit" type="submit" id="apply-submit"><span data-cr-submit-label>Submit application</span><span>↗</span></button>
            <p class="cr-form-note">Your application details will be shared with our hiring team for recruitment purposes.</p>
            </form>
            <div class="cr-apply-foot">Questions? <a href="mailto:hr@caroninfotech.com">Contact HR ↗</a></div>
            </aside>
        </div>
    </section>

    <section class="cr-section cr-other">
        <div class="container">
            <div class="cr-heading"><div><p class="cr-kicker"><span></span> More possibilities</p><h2>Explore other <em>roles.</em></h2></div><a class="cr-arrow-link" href="/careers#open-roles">All opportunities ↗</a>
        </div>
        <div class="cr-other-grid"><?php foreach($jobs as $j): if($j['id']===$job['id'])continue; ?><a href="/career?slug=<?=cr_e(rawurlencode($j['slug']))?>" class="cr-other-card"><span class="cr-dept"><?=cr_e($j['department'])?></span><h3><?=cr_e($j['title'])?></h3><p><?=cr_e($j['location'])?> · <?=cr_e($j['experience'])?></p><span class="cr-arrow-link">View role ↗</span></a><?php endforeach; ?></div>
        </div>
    </section>
</main>

<script src="/assets/js/careers-v2.js" defer></script>
<?php include 'includes/footer.php'; ?>
