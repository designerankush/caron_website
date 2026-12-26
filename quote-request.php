<?php
ini_set('display_errors', '0');
define('CI_FORM_HANDLER', true);
require __DIR__ . '/includes/form-mailer.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ci_form_result('quote', 'invalid', 'Please submit the quote form.', 405);
}
$name = ci_form_value('full-name');
$email = ci_form_value('email');
$phone = ci_form_value('number');
$budget = ci_form_value('budget');
$service = ci_form_value('project');
$message = ci_form_value('message');

$budgets = ['Under $5,000', '$5,000 – $15,000', '$15,000 – $50,000', '$50,000+', 'Not sure yet'];
$services = ['SaaS / Web Application', 'Mobile App (iOS / Android)', 'AI / ML Solution', 'Blockchain / Web3', 'UI/UX Design', 'Game Development', 'AR / VR', 'Not sure — need advice'];

if (ci_form_value('website') !== '' || strlen($name) < 3 || strlen($name) > 400
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
    || !preg_match('/^[0-9+() .-]{7,25}$/D', $phone)
    || strlen(preg_replace('/\D/', '', $phone)) < 7
    || !in_array($budget, $budgets, true) || !in_array($service, $services, true)
    || strlen($message) < 10 || strlen($message) > 20000) {
    ci_form_result('quote', 'invalid', 'Please complete all fields with valid details.', 422);
}

try {
    if (!ci_form_turnstile('quote')) {
        ci_form_result('quote', 'invalid', 'Please complete the CAPTCHA verification and try again.', 422);
    }
    if (!ci_form_throttle('quote')) {
        ci_form_result('quote', 'wait', 'Please wait 20 seconds before trying again.', 429);
    }
    $mail = ci_form_mailer($email, $name);
    $mail->Subject = 'New Quote Request | ' . $service;
    $mail->Body = require __DIR__ . '/includes/quote-email.php';
    $mail->AltBody = "New Quote Request — Caron Infotech\n\nFull name: {$name}\nEmail: {$email}\nPhone: {$phone}\nBudget: {$budget}\nService: {$service}\n\nProject details:\n{$message}";
    if (!$mail->send()) throw new RuntimeException('SMTP submission failed');
    error_log('Caron quote: SMTP accepted');

    // Automatic Customer email
    ci_send_auto_reply($email, $name, 'quote');

    ci_form_result('quote', 'sent', 'Thank you! Your quote request has been submitted.', 200);
} catch (Throwable $e) {
    error_log('Caron quote: submission failed (' . get_class($e) . ')');
    ci_form_result('quote', 'error', 'We could not send your request. Please contact us directly or try again.', 502);
}
