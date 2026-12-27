<?php
// Blog content is maintained in trusted, version-controlled JSON files.
function ci_blog_e($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function ci_blog_text($value) { return is_string($value) ? trim($value) : ''; }
function ci_blog_param($key) { return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : ''; }
function ci_blog_valid_slug($slug) { return is_string($slug) && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug); }
function ci_blog_read($path) {
    if (!is_file($path) || !is_readable($path)) return null;
    $raw = file_get_contents($path);
    $data = $raw === false ? null : json_decode($raw, true);
    return is_array($data) ? $data : null;
}
function ci_blog_category($post) {
    $category = ci_blog_text($post['category'] ?? '');
    if ($category !== '') return $category;
    $value = strtolower($post['slug'].' '.implode(' ', $post['tags']));
    $patterns = [
        'UI/UX Design'=>'ui[- /]*ux|ux-design|ui/ux',
        'Game Development'=>'game[- ]development',
        'Blockchain'=>'blockchain|web3',
        'Mobile Apps'=>'mobile[- ]app|android|ios',
        'Digital Marketing'=>'digital[- ]marketing',
        'AI & Automation'=>'(?:^|[- ])ai(?:[- ]|$)|machine[- ]learning|automation',
        'SaaS'=>'saas',
        'Web Development'=>'web[- ]development',
        'IoT'=>'(?:^|[- ])iot(?:[- ]|$)',
        'Software Development'=>'software[- ]development'
    ];
    foreach($patterns as $name=>$pattern) if(preg_match('~'.$pattern.'~i', $value)) return $name;
    return 'Technology';
}
function ci_blog_date($value) {
    if (!is_string($value) || !preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/D', trim($value), $m)) return '';
    if (!checkdate((int)$m[2], (int)$m[3], (int)$m[1])) return '';
    return sprintf('%04d-%02d-%02d', $m[1], $m[2], $m[3]);
}
function ci_blog_image($value) {
    $value = ltrim(ci_blog_text($value), '/');
    if ($value === '' || strpos($value, '..') !== false || !preg_match('~^assets/img/[a-zA-Z0-9_./-]+\.(?:jpeg|jpg|png|webp|avif|gif)$~iD', $value)) return '';
    return is_file(dirname(__DIR__).'/'.$value) ? '/'.$value : '';
}
function ci_blog_excerpt($html) {
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace(['</p>','</li>','</h2>'], ' ', $html)), ENT_QUOTES, 'UTF-8')));
    if (function_exists('mb_strimwidth')) return mb_strimwidth($text, 0, 185, '…', 'UTF-8');
    return strlen($text) > 185 ? substr($text, 0, 182).'...' : $text;
}
function ci_blog_all() {
    static $cache = null;
    if ($cache !== null) return $cache;
    $dir = dirname(__DIR__).'/data/blogs';
    // Legacy index is a read-only metadata fallback. New posts need only one file.
    $legacy = [];
    foreach (ci_blog_read($dir.'/index.json') ?? [] as $entry) {
        if (is_array($entry) && ci_blog_valid_slug($entry['slug'] ?? null)) $legacy[$entry['slug']] = $entry;
    }
    $posts = [];
    foreach(glob($dir.'/*.json') ?: [] as $path) {
        $filename = basename($path, '.json');
        if (strtolower($filename) === 'index' || substr($filename, 0, 1) === '_') continue;
        $post = ci_blog_read($path);
        if (!$post) continue;
        $slug = strtolower(ci_blog_text($post['slug'] ?? $filename));
        if (!ci_blog_valid_slug($slug) || isset($posts[$slug])) continue;
        if (strtolower(ci_blog_text($post['status'] ?? 'published')) !== 'published') continue;
        $title = ci_blog_text($post['title'] ?? '');
        $body = ci_blog_text($post['content_html'] ?? '');
        $date = ci_blog_date($post['date'] ?? '');
        if ($title === '' || $body === '' || $date === '') continue;
        $old = $legacy[$slug] ?? [];
        $tags = array_values(array_unique(array_filter(array_map('ci_blog_text', is_array($post['tags'] ?? null) ? $post['tags'] : []))));
        $entry = $post;
        $entry['slug'] = $slug;
        $entry['title'] = $title;
        $entry['date'] = $date;
        $entry['updated'] = ci_blog_date($post['updated'] ?? '') ?: $date;
        $entry['content_html'] = $body;
        $entry['tags'] = $tags;
        $entry['category'] = ci_blog_category($entry);
        $entry['image'] = ci_blog_image($post['image'] ?? '') ?: ci_blog_image($old['image'] ?? '');
        $entry['excerpt'] = ci_blog_text($post['excerpt'] ?? '') ?: ci_blog_text($old['excerpt'] ?? '') ?: ci_blog_excerpt($body);
        $entry['author'] = ci_blog_text($post['author'] ?? '') ?: 'Caron Infotech';
        $entry['minutes'] = max(1, (int)ceil(str_word_count(strip_tags($body)) / 220));
        $entry['featured'] = ($post['featured'] ?? false) === true;
        $posts[$slug] = $entry;
    }
    $cache = array_values($posts);
    usort($cache,function($a,$b) { return strcmp($b['date'],$a['date']) ?: strcmp($a['slug'],$b['slug']); });
    return $cache;
}
function ci_blog_url($slug) { return '/blog-detail?slug='.rawurlencode($slug); }
function ci_blog_display_date($post) { return date('M j, Y', strtotime($post['date'])); }
function ci_blog_list_url($query = '', $category = '', $page = 1) {
    $params = [];
    if ($query !== '') $params['q'] = $query;
    if ($category !== '') $params['category'] = $category;
    if ($page > 1) $params['page'] = $page;
    return '/blog'.($params ? '?'.http_build_query($params,'','&',PHP_QUERY_RFC3986) : '');
}
function ci_blog_related($post, $posts) {
    $others = array_values(array_filter($posts, function($p) use($post) { return $p['slug'] !== $post['slug']; }));
    usort($others, function($a,$b) use($post) {
        return (int)($b['category']===$post['category']) <=> (int)($a['category']===$post['category']) ?: strcmp($b['date'],$a['date']);
    });
    return array_slice($others,0,3);
}
