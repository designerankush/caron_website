<?php
ini_set('display_errors', '0');
define('CI_FORM_HANDLER', true);
require __DIR__ . '/includes/form-mailer.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ci_form_result('contact', 'invalid', 'Please submit the contact form.', 405);
}
$name = ci_form_value('full-name');
$email = ci_form_value('email');
$phone = ci_form_value('number');
$service = ci_form_value('project');
$message = ci_form_value('message');
$services = ['Mobile Development', 'Web Development', 'Game Development', 'E-commerce', 'Digital Marketing', 'Others'];

if (strlen($name) < 3 || strlen($name) > 480
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
    || !preg_match('/^[0-9+ -]{10,15}$/D', $phone)
    || strlen(preg_replace('/\D/', '', $phone)) < 7
    || !in_array($service, $services, true)
    || strlen($message) < 10 || strlen($message) > 16000) {
    ci_form_result('contact', 'invalid', 'Please complete all fields with valid details.', 422);
}

try {
    if (!ci_form_turnstile('contact')) {
        ci_form_result('contact', 'invalid', 'Please complete the CAPTCHA verification and try again.', 422);
    }
    if (!ci_form_throttle('contact')) {
        ci_form_result('contact', 'wait', 'Please wait 20 seconds before trying again.', 429);
    }
    $mail = ci_form_mailer($email, $name);
    $template = require __DIR__ . '/includes/contact-email.php';
    $mail->Subject = $template['subject'];
    $mail->Body = $template['html'];
    $mail->AltBody = $template['plain'];
    if (!$mail->send()) throw new RuntimeException('SMTP submission failed');
    error_log('Caron contact: SMTP accepted');
    
    // Send automatic acknowledgement to customer
    ci_send_auto_reply($email, $name, 'contact');

    ci_form_result('contact', 'sent', 'Thank you! Your message was submitted successfully.', 200);
} catch (Throwable $e) {
    error_log('Caron contact: submission failed (' . get_class($e) . ')');
    ci_form_result('contact', 'error', 'We could not send your message. Please contact us directly or try again.', 502);
}
