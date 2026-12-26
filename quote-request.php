<?php
// Separate from mail_go.php so existing Contact and Careers forms stay untouched.
function ci_quote_redirect(string $status): void {
    header('Location: /index.php?quote_status=' . $status . '#contact', true, 303);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ci_quote_redirect('invalid');
}
function ci_quote_value(string $key): string {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
$name = ci_quote_value('full-name');
$email = ci_quote_value('email');
$phone = ci_quote_value('number');
$budget = ci_quote_value('budget');
$service = ci_quote_value('project');
$message = ci_quote_value('message');
$budgets = ['Under $5,000', '$5,000 – $15,000', '$15,000 – $50,000', '$50,000+', 'Not sure yet'];
$services = ['SaaS / Web Application', 'Mobile App (iOS / Android)', 'AI / ML Solution', 'Blockchain / Web3', 'UI/UX Design', 'Game Development', 'AR / VR', 'Not sure — need advice'];
if (ci_quote_value('website') !== '' || strlen($name) < 3 || strlen($name) > 400 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 ||
    !preg_match('/^[0-9+() .-]{7,25}$/D', $phone) ||
    strlen(preg_replace('/\D/', '', $phone)) < 7 ||
    !in_array($budget, $budgets, true) || !in_array($service, $services, true) ||
    strlen($message) < 10 || strlen($message) > 20000) {
    ci_quote_redirect('invalid');
}
// Lightweight per-session throttle; not a substitute for production edge rate limiting.
if (!session_start()) {
    ci_quote_redirect('error');
}
$now = time();
if ($now - (int) ($_SESSION['ci_quote_last_attempt'] ?? 0) < 20) {
    session_write_close();
    ci_quote_redirect('wait');
}
$_SESSION['ci_quote_last_attempt'] = $now;
session_write_close();
try {
    require __DIR__ . '/bootstrap.php';
    require __DIR__ . '/vendor/autoload.php';
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = (string) ci_config('mail.host');
    $mail->Port = (int) ci_config('mail.port', 465);
    $mail->SMTPAuth = true;
    $mail->Username = (string) ci_config('mail.username');
    $mail->Password = (string) ci_config('mail.password');
    $mail->SMTPSecure = ci_config('mail.encryption', 'ssl') === 'ssl'
        ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
        : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPDebug = 0;
    $mail->Timeout = 20;
    $mail->CharSet = 'UTF-8';
    $from = (string) ci_config('mail.from_email');
    $mail->setFrom($from, (string) ci_config('mail.from_name', 'Caron Infotech'));
    $mail->addAddress((string) ci_config('mail.to_email', $from), (string) ci_config('mail.to_name', 'Caron Infotech'));
    $mail->addReplyTo($email, $name);
    $mail->Subject = 'New website quote request';
    $fields = ['Full name' => $name, 'Email' => $email, 'Phone / WhatsApp' => $phone, 'Budget range' => $budget, 'Service needed' => $service, 'Project details' => $message];
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $html = '<h2>New quote request — Caron Infotech</h2><table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse">';
    $plain = "New quote request — Caron Infotech\n\n";
    foreach ($fields as $label => $value) {
        $html .= '<tr><th align="left">' . $escape($label) . '</th><td>' . nl2br($escape($value)) . '</td></tr>';
        $plain .= $label . ': ' . $value . "\n";
    }
    $mail->isHTML(true);
    $mail->Body = $html . '</table>';
    $mail->AltBody = $plain;
    if (!$mail->send()) {
        throw new \RuntimeException('SMTP submission failed');
    }
    error_log('Caron quote: SMTP accepted; transaction ID: ' . preg_replace('/[^a-zA-Z0-9._-]/', '', (string) $mail->getSMTPInstance()->getLastTransactionID()));
    ci_quote_redirect('sent');
} catch (\Throwable $e) {
    // Do not log SMTP credentials or customer content.
    error_log('Caron quote: mail submission failed (' . get_class($e) . ')');
    ci_quote_redirect('error');
}
