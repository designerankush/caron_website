<?php
if (!defined('CI_FORM_HANDLER')) { http_response_code(404); exit; }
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
  <div style="display:none;max-height:0;max-width:0;overflow:hidden;opacity:0;font-size:1px;line-height:1px;mso-hide:all;">A new project enquiry from {$ciName}. Review the details and reply to the client.</div>
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#edf0f2" style="width:100%;background-color:#edf0f2;">
    <tr><td align="center" style="padding:28px 12px;">
      <!--[if mso]><table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0"><tr><td><![endif]-->
      <table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:640px;background-color:#ffffff;border:1px solid #dfe5e8;border-radius:14px;">
        <tr><td bgcolor="#0c1519" class="ci-email-pad" style="padding:24px 32px;background-color:#0c1519;border-radius:13px 13px 0 0;">
          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
            <tr>
            <td valign="middle" align="left">
                <a href="https://caroninfotech.com/" style="text-decoration:none;">
                  <img src="https://caroninfotech.com/assets/img/logo-email.png" alt="Caron Infotech" width="145" style="display:block;width:145px;max-width:100%;height:auto;border:0;">
                </a>
              </td>
              <td align="right" valign="middle" style="font-size:11px;line-height:16px;color:#a4b8bf;">WEBSITE<br>ENQUIRY</td>
            </tr>
          </table>
        </td></tr>
        <tr><td height="4" bgcolor="#05abc3" style="height:4px;font-size:1px;line-height:4px;background-color:#05abc3;">&nbsp;</td></tr>
        <tr><td class="ci-email-pad" style="padding:30px 32px 24px;">
          <div style="font-weight:bold;font-size:11px;line-height:16px;letter-spacing:1.2px;color:#08778a;text-transform:uppercase;">New project enquiry</div>
          <h1 class="ci-email-title" style="font-size:34px;line-height:40px;letter-spacing:-1px;margin:8px 0 10px;color:#14262d;">New quote request</h1>
          <p style="font-size:15px;line-height:23px;margin:0;color:#52636a;">A potential client has requested a quote through the Caron Infotech website.</p>
          <p style="font-size:12px;line-height:18px;margin:14px 0 0;color:#65777f;">Received: {$ciReceived}</p>
        </td></tr>
        <tr><td class="ci-email-pad" style="padding:0 32px 25px;">
          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;">
            <tr>
              <td class="ci-email-stack" width="50%" valign="top" bgcolor="#e8f7f9" style="background-color:#e8f7f9;border:1px solid #c7e8ed;border-radius:10px;padding:16px 15px;">
                <div style="font-size:11px;line-height:17px;letter-spacing:.6px;font-weight:bold;text-transform:uppercase;color:#08778a;">Estimated budget</div>
                <div style="margin-top:7px;font-size:20px;line-height:27px;font-weight:bold;color:#15333c;word-break:break-word;">{$ciBudget}</div>
              </td>
              <td class="ci-email-gap" width="12" style="width:12px;font-size:1px;">&nbsp;</td>
              <td class="ci-email-stack" width="50%" valign="top" bgcolor="#f3f5f6" style="background-color:#f3f5f6;border:1px solid #dfe6e9;border-radius:10px;padding:16px 15px;">
                <div style="font-size:11px;line-height:17px;letter-spacing:.6px;font-weight:bold;text-transform:uppercase;color:#52636a;">Service required</div>
                <div style="margin-top:7px;font-size:17px;line-height:25px;font-weight:bold;color:#15333c;word-break:break-word;">{$ciService}</div>
              </td>
            </tr>
          </table>
        </td></tr>
        <tr><td class="ci-email-pad" style="padding:0 32px 25px;">
          <h2 style="font-size:18px;line-height:25px;margin:0 0 12px;color:#14262d;">Client details</h2>
          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;border:1px solid #dfe6e9;border-radius:10px;">
            <tr><td width="31%" valign="top" style="padding:13px 15px;font-size:12px;line-height:19px;color:#65777f;border-bottom:1px solid #e7ecee;">Full name</td><td style="padding:13px 15px;font-size:14px;line-height:21px;color:#14262d;border-bottom:1px solid #e7ecee;word-break:break-word;font-weight:bold;">{$ciName}</td></tr>
            <tr><td width="31%" valign="top" style="padding:13px 15px;font-size:12px;line-height:19px;color:#65777f;border-bottom:1px solid #e7ecee;">Email address</td><td style="padding:13px 15px;font-size:14px;line-height:21px;border-bottom:1px solid #e7ecee;word-break:break-word;"><a href="{$ciReply}" style="color:#08778a;text-decoration:underline;">{$ciEmail}</a></td></tr>
            <tr><td width="31%" valign="top" style="padding:13px 15px;font-size:12px;line-height:19px;color:#65777f;">Phone / WhatsApp</td><td style="padding:13px 15px;font-size:14px;line-height:21px;word-break:break-word;"><a href="{$ciPhoneLink}" style="color:#08778a;text-decoration:underline;">{$ciPhone}</a></td></tr>
          </table>
        </td></tr>
        <tr><td class="ci-email-pad" style="padding:0 32px 28px;">
          <h2 style="font-size:18px;line-height:25px;margin:0 0 12px;color:#14262d;">Project details</h2>
          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f5f7f8" style="width:100%;background-color:#f5f7f8;border-radius:8px;">
            <tr><td style="padding:17px 18px;border-left:3px solid #05abc3;font-size:14px;line-height:23px;color:#344950;word-break:break-word;overflow-wrap:anywhere;">{$ciMessage}</td></tr>
          </table>
        </td></tr>
        <tr><td class="ci-email-pad" style="padding:0 32px 32px;">
          <table role="presentation" border="0" cellpadding="0" cellspacing="0">
            <tr><td bgcolor="#05abc3" style="background-color:#05abc3;border-radius:8px;">
              <a href="{$ciReply}" style="display:inline-block;border:1px solid #05abc3;border-radius:8px;padding:13px 23px;color:#08171d;font-size:14px;line-height:22px;font-weight:bold;text-decoration:none;">Reply to client &nbsp;&rarr;</a>
            </td></tr>
          </table>
          <p style="margin:12px 0 0;font-size:12px;line-height:18px;color:#65777f;">You can also reply directly to this notification.</p>
        </td></tr>
        <tr><td bgcolor="#f3f5f6" class="ci-email-pad" style="background-color:#f3f5f6;border-top:1px solid #dfe6e9;padding:20px 32px;border-radius:0 0 13px 13px;">
          <div style="font-size:13px;line-height:20px;font-weight:bold;color:#14262d;">Caron Infotech</div>
          <div style="font-size:12px;line-height:20px;color:#65777f;">Automated notification from your website's quote form.</div>
          <a href="https://caroninfotech.com/" style="font-size:12px;line-height:20px;color:#08778a;text-decoration:underline;">caroninfotech.com</a>
        </td></tr>
      </table>
      <!--[if mso]></td></tr></table><![endif]-->
    </td></tr>
  </table>
</body>
</html>
HTML;
