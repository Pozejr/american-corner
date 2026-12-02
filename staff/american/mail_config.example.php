<?php
/**
 * Email settings for password-reset emails (Gmail SMTP).
 *
 * 1. Copy this file to mail_config.php (that file is git-ignored).
 * 2. Turn on 2-Step Verification for the Gmail account:
 *      https://myaccount.google.com/security
 * 3. Create an App Password (16 characters) and paste it below.
 *      https://myaccount.google.com/apppasswords
 *    Your normal Gmail password will NOT work.
 */
return [
    'host'       => 'smtp.gmail.com',
    'port'       => 465,          // 465 with 'ssl', or 587 with 'tls'
    'secure'     => 'ssl',        // 'ssl' or 'tls'
    'username'   => 'your.address@gmail.com',
    'password'   => 'xxxx xxxx xxxx xxxx',   // Gmail App Password
    'from_email' => 'your.address@gmail.com', // Gmail rewrites this to the account address anyway
    'from_name'  => 'American Corner Management System',

    // Public address of this app, used in the reset link. Leave empty to build it from the request.
    // Example: 'http://localhost/american-corner/staff/american'
    'base_url'   => '',

    // Set to false ONLY if you get a "certificate verify failed" error on XAMPP/Windows
    // and cannot fix openssl.cafile in php.ini.
    'verify_peer' => true,
];
