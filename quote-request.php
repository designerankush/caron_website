<?php
/**
 * Caron Infotech — internal quote notification.
 * Include from quote-request.php after validating $name, $email, $phone,
 * $budget, $service and $message. Returns the HTML email body.
 */
$ciQuoteEsc = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$ciName = $ciQuoteEsc($name);
$ciEmail = $ciQuoteEsc($email);
$ciPhone = $ciQuoteEsc($phone);
$ciBudget = $ciQuoteEsc($budget);
$ciService = $ciQuoteEsc($service);
$ciMessage = nl2br($ciQuoteEsc($message), false);
$ciReceived = $ciQuoteEsc((new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('d M Y, h:i A') . ' IST');

$ciReply = $ciQuoteEsc(
    'mailto:' . str_replace('%40', '@', rawurlencode($email)) .
    '?subject=' . rawurlencode('Re: Your project enquiry | Caron Infotech')
);
$ciPhoneDigits = preg_replace('/[^0-9]/', '', $phone);
$ciPhoneLink = $ciQuoteEsc('tel:' . (str_starts_with($phone, '+') ? '+' : '') . $ciPhoneDigits);

return <<<HTML
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>New quote request | Caron Infotech</title>
<style>
@media only screen and (max-width: 520px) {
  .ci-email-pad { padding-left:20px !important; padding-right:20px !important; }
  .ci-email-title { font-size:29px !important; line-height:36px !important; }
  .ci-email-stack { display:block !important; width:100% !important; }
  .ci-email-gap { display:block !important; height:12px !important; width:100% !important; }
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#edf0f2;color:#1c292e;font-family:Arial,Helvetica,sans-serif;-webkit-text-size-adjust:100%;">