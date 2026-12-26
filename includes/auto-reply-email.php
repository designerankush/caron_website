<?php

if (!defined('CI_FORM_HANDLER')) {
    http_response_code(404);
    exit;
}

$safeName = htmlspecialchars(
    $name,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$isQuote = $formType === 'quote';

$heading = $isQuote
    ? 'Your quote request is received!'
    : 'Thanks for reaching out!';

$description = $isQuote
    ? 'We have received your request for a quote. Our team will review your project requirements and prepare the next steps.'
    : 'We have received your enquiry and appreciate your interest in working with Caron Infotech.';

$year = date('Y');

return <<<HTML

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{$heading}</title>
</head>

<body style="margin:0;padding:0;background:#edf0f2;font-family:Arial,Helvetica,sans-serif;color:#344950;">

    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#edf0f2;">
        <tr>
            <td align="center" style="padding:30px 12px;"> 
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                    style="max-width:620px;background:#ffffff;border-radius:14px;overflow:hidden;">
                
                    <tr>
                        <td style="background:#0c1519;padding:28px 32px;">
                            <a href="https://caroninfotech.com/">
                                <img src="https://caroninfotech.com/assets/img/logo.svg" alt="Caron Infotech" width="145" style="display:block;width:145px;max-width:100%;height:auto;border:0;">
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td height="4" style="background:#05abc3;"></td>
                    </tr>
                    <!-- Main content -->
                    <tr>
                        <td style="padding:36px 32px;">
                            <table cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td width="54" height="54" align="center"
                                        style="background:#e8f7f9;border-radius:50%;
                                        font-size:26px;color:#08778a;">
                                        &#10003;
                                    </td>
                                </tr>
                            </table>

                            <h1 style="margin:24px 0 18px;font-size:32px;line-height:39px;
                                    letter-spacing:-1px;color:#14262d;">
                                {$heading}
                            </h1>

                            <p style="font-size:15px;line-height:25px;">
                                Hi <strong>{$safeName}</strong>,
                            </p>

                            <p style="font-size:15px;line-height:25px;color:#52636a;">
                                {$description}
                            </p>

                            <p style="font-size:15px;line-height:25px;color:#52636a;">
                                Our team aims to get back to you within
                                <strong>24 hours.</strong>
                            </p>

                            <!-- Next steps -->
                            <table width="100%" cellpadding="0" cellspacing="0"
                                role="presentation"
                                style="background:#e8f7f9;border:1px solid #c7e8ed;
                                border-radius:10px;margin-top:26px;">
                                <tr>
                                    <td style="padding:22px;">
                                        <h2 style="margin:0 0 16px;font-size:18px;color:#15333c;">
                                            What happens next?
                                        </h2>
                                        <p style="margin:0 0 12px;font-size:14px;line-height:22px;">
                                            <span style="color:#08778a;">&#10003;</span>
                                            Review your project requirements
                                        </p>
                                        <p style="margin:0 0 12px;font-size:14px;line-height:22px;">
                                            <span style="color:#08778a;">&#10003;</span>
                                            Discuss your goals and expectations
                                        </p>
                                        <p style="margin:0;font-size:14px;line-height:22px;">
                                            <span style="color:#08778a;">&#10003;</span>
                                            Provide a tailored solution and estimate
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Button -->
                            <table cellpadding="0" cellspacing="0" role="presentation" style="margin-top:28px;">
                                <tr>
                                    <td bgcolor="#05abc3" style="border-radius:8px;">
                                        <a href="https://caroninfotech.com/"
                                        style="display:inline-block;padding:15px 25px;
                                        background:#05abc3;border-radius:8px;
                                        color:#08171d;text-decoration:none;font-size:14px;
                                        font-weight:bold;">
                                            Explore Caron Infotech &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin-top:28px;font-size:14px;line-height:23px;">
                                Have any additional questions? Feel free to reply
                                directly to this email.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="border-top:1px solid #e5eaec;margin-top:28px;">
                                <tr>
                                    <td style="padding-top:24px;"> 
                                        <p style="font-size:14px;margin:0 0 5px;">
                                            Best regards,
                                        </p>
                                        <p style="font-weight:bold;font-size:16px;color:#14262d;margin:0 0 12px;">
                                            Team Caron Infotech
                                        </p> 
                                        <a href="tel:+919872612298" style="color:#08778a;font-size:14px;text-decoration:none;">
                                            +91 98726 12298
                                        </a>

                                        <br>

                                        <a href="mailto:manish@caroninfotech.com" style="color:#08778a;font-size:14px;line-height:28px;text-decoration:none;">
                                            manish@caroninfotech.com
                                        </a>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background:#f3f5f6;padding:24px 20px;border-top:1px solid #dfe6e9;"> 
                            <p style="margin:0 0 7px;font-size:12px;color:#65777f;">
                                &copy; {$year} Caron Infotech. All rights reserved.
                            </p>
                            <p style="margin:0 0 7px;font-size:12px;color:#65777f;">
                                Sector 70, SAS Nagar, Punjab, India
                            </p>
                            <p style="margin:0;font-size:11px;color:#65777f;">
                                This automated acknowledgement was sent in response
                                to an enquiry submitted on our website.
                            </p>
                        </td>
                    </tr>
                </table> 
            </td>
        </tr>
    </table>

</body>
</html>

HTML;