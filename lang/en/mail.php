<?php

return [
    'layout' => [
        'company' => 'THK HOLDINGS VIETNAM',
        'tagline' => ':app System',
        'greeting' => 'Dear :name,',
        'regards' => 'Best regards,',
        'button_fallback' => 'If the ":action" button does not work, copy and paste the following link into your web browser:',
        'automated' => 'This is an automated message from the :app system. Please do not reply to this email.',
        'rights' => 'All rights reserved.',
    ],
    'account_activation' => [
        'subject' => '[:app] Activate your account',
        'title' => 'Welcome to :company',
        'intro' => 'Your account on the :app system has been created successfully.',
        'account_label' => 'Login account',
        'action_hint' => 'To get started, please click the button below to activate your account and set your password.',
        'button' => 'Activate account',
        'expiry' => 'This activation link is valid until :time and can be used only once. If it has expired, please contact your administrator to receive a new one.',
        'ignore' => 'If you believe you received this email by mistake, please ignore it or contact your administrator.',
    ],
    'password_reset_link' => [
        'subject' => '[:app] Password reset request',
        'title' => 'Reset your password',
        'intro' => 'We received a request to reset the password for the account :email on the :app system.',
        'action_hint' => 'Please click the button below to create a new password.',
        'button' => 'Reset password',
        'expiry' => 'This link is valid for :minutes minutes and can be used only once.',
        'ignore' => 'If you did not make this request, please ignore this email. Your current password will remain unchanged.',
    ],
    'password_reset' => [
        'subject' => '[:app] Your account password has been reset',
        'title' => 'Your password has been reset',
        'intro' => 'An administrator has reset the password for the account :email on the :app system. You can sign in with the temporary password below:',
        'password_label' => 'Temporary password',
        'button' => 'Sign in',
        'change_notice' => 'For security reasons, please change your password immediately after signing in and do not share it with anyone.',
        'warning' => 'If you did not request this change, please contact your administrator immediately.',
    ],
];
