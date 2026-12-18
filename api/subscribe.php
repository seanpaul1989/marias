<?php
require __DIR__ . '/_lib.php';
require_post();

$email = field('email', 200);
if (!valid_email($email)) {
    respond(422, ['ok' => false, 'errors' => ['email' => 'Please enter a valid email address.']]);
}

rate_limit('subscribe');

save_row('newsletter-subscribers.csv', [
    'subscribed' => gmdate('Y-m-d H:i:s') . ' UTC',
    'email'      => mb_strtolower($email),
    'consent'    => 'Subscribed via website form, agreed to Privacy Policy',
]);

notify('New newsletter subscriber', "New subscriber: $email");

respond(200, ['ok' => true]);
