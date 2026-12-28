<?php

// 1) Load central meta map
$__metaMap = [];
$__metaFile = __DIR__ . '/page-meta.php';
if (is_file($__metaFile)) {
  $__metaMap = include $__metaFile;
}

// 2) Detect current page (index.php, about.php, etc.)
$__currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

// 3) Pick meta from config unless page already set $page_title / $meta_description
$__defaultTitle = 'Caron Infotech';
$__defaultDesc  = 'Caron Infotech - Web, Mobile, AI & Software Development.';

$__pageMeta = $__metaMap[$__currentPage] ?? [];
$page_title = isset($page_title) && trim($page_title) !== ''
  ? $page_title
  : ($__pageMeta['title'] ?? $__defaultTitle);

$meta_description = isset($meta_description) && trim($meta_description) !== ''
  ? $meta_description
  : ($__pageMeta['desc'] ?? $__defaultDesc);

$focus_keyword = isset($focus_keyword) && trim($focus_keyword) !== ''
  ? $focus_keyword
  : ($__pageMeta['focus'] ?? '');

// 4) SEO Canonical URL

$__baseUrl = 'https://caroninfotech.com';

$__path = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

// Remove PHP and HTML extensions
$__path = preg_replace('/\.(php|html)$/i', '', $__path);

// Remove trailing slash
$__path = rtrim($__path, '/');

// Normalize homepage
if ($__path === '' || $__path === '/index') {
    $__path = '/';
}

// Default canonical URL
$__url = $__baseUrl . $__path;

// Preserve dynamic page identifiers
if (in_array($__path, [
    '/blog-detail',
    '/portfolio-project',
    '/career'
], true)) {

    $slug = $_GET['slug'] ?? '';

    if (is_string($slug) && $slug !== '') {
        $__url .= '?slug=' . rawurlencode($slug);
    }
}

// Preserve blog pagination
if ($__path === '/blog') {
    $pageNumber = filter_var(
        $_GET['page'] ?? 1,
        FILTER_VALIDATE_INT
    );

    if ($pageNumber > 1) {
        $__url .= '?page=' . $pageNumber;
    }
}

// Support page-specific canonical URLs
if (
    isset($canonical) &&
    is_string($canonical) &&
    $canonical !== ''
) {
    $__url = $canonical;
}

// Optional: choose OG image (keep your existing default)
$og_image = $og_image ?? $__baseUrl . '/assets/img/about/social-card.jpg';
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-WSNPM2W8');</script>
  <!-- End Google Tag Manager -->

  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  
  <title><?= htmlspecialchars($page_title) ?></title> 
  <meta name="description" content="<?= htmlspecialchars($meta_description) ?>"> 
  <?php
    // SEO: Search engine indexing control
    $__noindexPages = [
        'thank-you.php',
        'mysql-admin.php',
        'mail_go.php',
        'careers_apply.php',
        'blog-details-old.php',
        'offline.html',
        '404.html'
    ];
    $__robots = (
        in_array($__currentPage, $__noindexPages, true)
        || http_response_code() === 404
    )
        ? 'noindex, follow'
        : 'index, follow, max-image-preview:large';

    // Allow page-specific robots configuration
    $__robots = $meta_robots ?? $__robots;
  ?>
  <meta name="robots" content="<?= htmlspecialchars($__robots) ?>">

  <link rel="canonical" href="<?= htmlspecialchars($__url) ?>">
  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($meta_description) ?>" />
  <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>" />
  <meta property="og:url" content="<?= htmlspecialchars($__url) ?>" />
  <meta property="og:type" content="website" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars($meta_description) ?>" />
  <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>" />
  <meta name="google-site-verification" content="mn9z9TPLdLqsHMZ9ANr8a0ojFrRwowSrbfRXWpsknzk" />
  <meta name="google-site-verification" content="wpxXoEbbbYhzQDjIvsVkPPHvNpENpiPZ4hwP_afUVCQ" />
 
  <!-- SEO & Browser Favicons --> 
  <link rel="icon" type="image/png" sizes="192x192" href="/assets/img/favicons/android-chrome-192x192.png"> 
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicons/favicon-32x32.png"> 
  <link rel="icon" type="image/png" sizes="16x16" href="/assets/img/favicons/favicon-16x16.png"> 
  <link rel="shortcut icon" type="image/x-icon" href="/assets/img/favicons/favicon.ico"> 
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/img/favicons/apple-touch-icon.png"> 
  <meta name="msapplication-TileImage" content="/assets/img/favicons/mstile-150x150.png"> 
  <meta name="msapplication-TileColor" content="#0A1018">

  <link rel="manifest" href="/manifest.json">
  <meta name="theme-color" content="#080808"> 
  
  <!-- CSS Files -->
  <link rel="stylesheet" href="assets/css/plugins/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/plugins/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/plugins/slick.css">
  <link rel="stylesheet" href="assets/css/plugins/lightgallery.min.css">
  <link rel="stylesheet" href="assets/css/plugins/animate.css">

  <!-- header css -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/request-quote.css">

  <?php if (!empty($isHomePage)): ?>
    <link rel="stylesheet" href="assets/css/home.css">
  <?php endif; ?>

  <?php if (!empty($ciContactPage)): ?>
    <link rel="stylesheet" href="/assets/css/contact-us.css">
  <?php endif; ?>

  <?php require __DIR__ . '/seo-schema.php'; ?>
</head>

<body>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WSNPM2W8"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <div class="cs-preloader cs-center">
    <div class="cs-preloader_in">
      <img src="assets/img/caron-animated-loader.svg" alt="Caron Infotech" width="280" height="80">
    </div>
  </div>

  <?php include 'includes/nav.php'; ?>
  <!-- End Header Section -->