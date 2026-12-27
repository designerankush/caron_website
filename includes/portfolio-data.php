<?php
function ci_pf_escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function ci_pf_categories(): array {
    return ['all'=>'All work','shopify'=>'Shopify','ecommerce'=>'E-commerce','web'=>'Web Development','mobile'=>'App Development','design'=>'UI/UX Design','game'=>'Game Development','blockchain'=>'Blockchain','saas'=>'SaaS'];
}
function ci_pf_projects(): array {
    $file = __DIR__ . '/../data/portfolio.json';
    $items = is_file($file) ? json_decode(file_get_contents($file), true) : [];
    return is_array($items) ? array_values(array_filter($items, static function ($p) {
        return is_array($p) && isset($p['slug'],$p['title'],$p['thumb'],$p['image'],$p['categories']) &&
            is_string($p['slug']) && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$p['slug']) && is_array($p['categories']);
    })) : [];
}
function ci_pf_link(array $p): string {
    $link = $p['link'] ?? '';
    if (!is_string($link)) return '';
    if (preg_match('~^https://[^\s]+$~iD', $link) && filter_var($link, FILTER_VALIDATE_URL)) return $link;
    if (preg_match('/^[a-z0-9-]+-case-study\.php$/D',$link)) return $link;
    return '';
}
function ci_pf_detail(array $p): string {
    return '/portfolio-project?slug=' . rawurlencode($p['slug']);
}
