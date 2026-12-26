<?php
// Shared server-side validation and SMTP configuration for the two form endpoints.
if (!defined('CI_FORM_HANDLER')) { http_response_code(404); exit; }

function ci_form_value(string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function ci_form_result(string $form, string $status, string $message, int $code): void {
    header('Cache-Control: no-store');
    $ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
        || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
    if ($ajax) {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        $ok = $status === 'sent';
        echo json_encode([
            'success' => $ok,
            'status' => $form === 'contact' ? ($ok ? 'success' : 'error') : $status,
            'message' => $message
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    } else {
        $path = $form === 'quote'
            ? '/?quote_status=' . rawurlencode($status) . '#contact'
            : '/contact?status=' . ($status === 'sent' ? 'success' : 'error');
        header('Location: ' . $path, true, 303);
    }
    exit;
}

function ci_form_turnstile(string $action): bool {
    $token = ci_form_value('cf-turnstile-response');
    if ($token === '' || strlen($token) > 2048) return false;

    // Reuse the server's existing private secret; do not put it in public files.
    $path = '/etc/caroninfotech/turnstile.php';
    $secret = '';
    if (is_readable($path)) {
        $settings = require $path;
        if (is_string($settings)) {
            $secret = $settings;
        } elseif (is_array($settings)) {
            $secret = $settings['secret'] ?? $settings['secret_key'] ?? $settings['secretKey']
                ?? $settings['turnstile_secret'] ?? '';
        }
    }
    if ((!is_string($secret) || trim($secret) === '') && defined('TURNSTILE_SECRET_KEY')) {
        $secret = constant('TURNSTILE_SECRET_KEY');
    }
    if ((!is_string($secret) || trim($secret) === '') && defined('TURNSTILE_SECRET')) {
        $secret = constant('TURNSTILE_SECRET');
    }
    if (!is_string($secret) || trim($secret) === '') {
        $secret = getenv('TURNSTILE_SECRET_KEY') ?: '';
    }
    if (!is_string($secret) || trim($secret) === '') {
        error_log('Caron forms: Turnstile secret unavailable');
        throw new RuntimeException('Turnstile secret unavailable');
    }
    if (!function_exists('curl_init')) {
        error_log('Caron forms: PHP cURL extension unavailable');
        throw new RuntimeException('PHP cURL extension unavailable');
    }
    $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    if ($ch === false) throw new RuntimeException('Turnstile unavailable');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['secret' => trim($secret), 'response' => $token]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    ]);
    $body = curl_exec($ch);
    $http = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    if (!is_string($body) || $http !== 200) {
        throw new RuntimeException('Turnstile request failed');
    }
    $data = json_decode($body, true);
    if (!is_array($data) || !isset($data['success'])) {
        throw new RuntimeException('Turnstile response invalid');
    }
    return $data['success'] === true
        && ($data['action'] ?? '') === $action
        && in_array(strtolower((string) ($data['hostname'] ?? '')),
            ['caroninfotech.com', 'www.caroninfotech.com'], true);
}

function ci_form_throttle(string $form): bool {
    if (!session_start()) throw new RuntimeException('Session unavailable');
    $key = 'ci_' . $form . '_last_attempt';
    $now = time();
    $allowed = $now - (int) ($_SESSION[$key] ?? 0) >= 20;
    if ($allowed) $_SESSION[$key] = $now;
    session_write_close();
    return $allowed;
}

function ci_form_mailer(string $email, string $name): \PHPMailer\PHPMailer\PHPMailer {
    global $config;
    $root = dirname(__DIR__);
    if (!is_readable('/etc/caroninfotech/config.php')) {
        error_log('Caron forms: Mail config unavailable');
        throw new RuntimeException('Mail config unavailable');
    }
    require_once $root . '/bootstrap.php';
    if (!is_readable($root . '/vendor/autoload.php')) {
        error_log('Caron forms: Composer dependencies unavailable');
        throw new RuntimeException('Composer dependencies unavailable');
    }
    require_once $root . '/vendor/autoload.php';
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = (string) ci_config('mail.host');
    $mail->Port = (int) ci_config('mail.port', 587);
    $mail->SMTPAuth = true;
    $mail->Username = (string) ci_config('mail.username');
    $mail->Password = (string) ci_config('mail.password');
    $mail->SMTPSecure = ci_config('mail.encryption', 'tls') === 'ssl'
        ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
        : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPDebug = 0;
    $mail->Timeout = 20;
    $mail->CharSet = 'UTF-8';
    $from = (string) ci_config('mail.from_email');
    $mail->setFrom($from, (string) ci_config('mail.from_name', 'Caron Infotech'));
    $mail->addAddress((string) ci_config('mail.to_email', $from), (string) ci_config('mail.to_name', 'Caron Infotech'));
    $mail->addReplyTo($email, $name);
    $mail->isHTML(true);
    return $mail;
}
