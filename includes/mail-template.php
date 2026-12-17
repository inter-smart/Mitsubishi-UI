<?php
/* HTML + plain-text body of the enquiry notification e-mail sent by send-mail.php.
 * Built for mail clients, not browsers: nested tables, inline styles, bgcolor fallbacks, system fonts, PNG logo (no SVG, web fonts, flexbox, object-fit or gradients that Outlook/Gmail drop). */

function mmk_mail_html(array $rows, string $message, string $type, string $name, string $email, string $logoUrl): string
{
    $h = fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $font = "font-family:Arial,Helvetica,sans-serif;";
    $date = date('d M Y, H:i');

    $logo = $logoUrl !== ''
        ? '<img src="' . $h($logoUrl) . '" width="110" alt="Mitsubishi Motors" style="display:block;margin:0 auto;border:0;width:110px;height:auto;">'
        : '<span style="' . $font . 'font-size:20px;font-weight:bold;letter-spacing:2px;color:#ffffff;">MITSUBISHI MOTORS LIBYA</span>';

    $details = '';
    foreach ($rows as $label => $value) {
        $cell = $label === 'Email' ? '<a href="mailto:' . $h($value) . '" style="color:#ed0000;text-decoration:none;">' . $h($value) . '</a>'
            : ($label === 'Phone' ? '<a href="tel:' . $h(preg_replace('/[^\d+]/', '', $value)) . '" style="color:#ed0000;text-decoration:none;">' . $h($value) . '</a>' : $h($value));
        $details .= '<tr><td width="130" valign="top" style="' . $font . 'padding:10px 12px 10px 0;border-bottom:1px solid #e6e6e6;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#6b6b70;">' . $h($label) . '</td>'
            . '<td valign="top" style="' . $font . 'padding:10px 0;border-bottom:1px solid #e6e6e6;font-size:15px;line-height:22px;color:#0b0b0c;">' . $cell . '</td></tr>';
    }

    $msg = $message === '' ? '' : '<tr><td style="padding:24px 40px 0;"><p style="' . $font . 'margin:0 0 8px;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#6b6b70;">Message</p>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td bgcolor="#f4f4f5" style="' . $font . 'padding:16px;border-left:3px solid #ed0000;font-size:15px;line-height:24px;color:#0b0b0c;">' . nl2br($h($message), false) . '</td></tr></table></td></tr>';

    return '<!DOCTYPE html><html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office"><head>'
        . '<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta http-equiv="X-UA-Compatible" content="IE=edge">'
        . '<meta name="x-apple-disable-message-reformatting"><meta name="format-detection" content="telephone=no,address=no,email=no,date=no">'
        . '<meta name="color-scheme" content="light"><meta name="supported-color-schemes" content="light">'
        . '<title>New website enquiry</title>'
        . '<!--[if mso]><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->'
        . '<style>body{margin:0;padding:0;}table{border-collapse:collapse;}img{-ms-interpolation-mode:bicubic;}a{text-decoration:none;}'
        . '@media only screen and (max-width:620px){.mm-w{width:100%!important;}.mm-p{padding-left:20px!important;padding-right:20px!important;}}</style>'
        . '</head><body style="margin:0;padding:0;background:#ececee;" bgcolor="#ececee">'
        . '<div style="display:none;max-height:0;overflow:hidden;opacity:0;font-size:1px;line-height:1px;color:#ececee;">' . $h('New enquiry from ' . $name . ' (' . $type . ' form)') . '&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#ececee"><tr><td align="center" style="padding:24px 10px;">'
        . '<!--[if mso]><table role="presentation" width="600" align="center" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->'
        . '<table role="presentation" class="mm-w" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:600px;max-width:600px;background:#ffffff;">'
        // red bar
        . '<tr><td align="center" bgcolor="#ed0000" style="' . $font . 'padding:10px 20px;font-size:14px;letter-spacing:1px;text-transform:uppercase;color:#ffffff;">New website enquiry</td></tr>'
        // logo on dark (the logo artwork has white lettering)
        . '<tr><td align="center" bgcolor="#0b0b0c" style="padding:30px 20px;">' . $logo . '</td></tr>'
        // heading
        . '<tr><td class="mm-p" style="padding:36px 40px 8px;text-align:center;"><h1 style="' . $font . 'margin:0 0 8px;font-size:24px;line-height:30px;font-weight:bold;color:#0b0b0c;">New enquiry from ' . $h($name) . '</h1>'
        . '<p style="' . $font . 'margin:0;font-size:14px;line-height:22px;color:#6b6b70;">' . $h($type) . ' form &middot; received ' . $h($date) . '</p></td></tr>'
        // details
        . '<tr><td class="mm-p" style="padding:24px 40px 0;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">' . $details . '</table></td></tr>'
        . preg_replace('/<td style="padding:24px 40px 0;">/', '<td class="mm-p" style="padding:24px 40px 0;">', $msg, 1)
        // reply button (table-based so Outlook renders it)
        . '<tr><td align="center" style="padding:32px 40px 40px;"><table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>'
        . '<td align="center" bgcolor="#ed0000" style="background:#ed0000;"><a href="mailto:' . $h($email) . '" style="' . $font . 'display:inline-block;padding:14px 32px;font-size:14px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;color:#ffffff;text-decoration:none;">Reply to ' . $h($name) . '</a></td>'
        . '</tr></table></td></tr>'
        // footer
        . '<tr><td align="center" bgcolor="#c40000" style="' . $font . 'padding:14px 20px;font-size:12px;line-height:18px;color:#ffffff;">&copy; ' . date('Y') . ' Mitsubishi Motors Libya. This message was sent by the website enquiry form; reply to answer the visitor directly.</td></tr>'
        . '</table>'
        . '<!--[if mso]></td></tr></table><![endif]-->'
        . '</td></tr></table></body></html>';
}

function mmk_mail_text(array $rows, string $message): string
{
    $t = '';
    foreach ($rows as $label => $value) {
        $t .= $label . ': ' . $value . "\n";
    }
    return $t . ($message !== '' ? "\nMessage:\n" . $message . "\n" : '');
}
