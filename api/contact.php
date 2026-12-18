<?php
require __DIR__ . '/_lib.php';
require_post();

$name    = field('name', 100);
$email   = field('email', 200);
$topic   = field('topic', 60);
$message = field('message', 5000);

$topics = ['Question about a recipe', 'Recipe request', 'Feedback', 'Collaboration', 'Something else'];
$errors = [];
if (mb_strlen($name) < 2)         $errors['name'] = 'Please enter your name.';
if (!valid_email($email))         $errors['email'] = 'Please enter a valid email address.';
if (!in_array($topic, $topics, true)) $errors['topic'] = 'Please choose a topic.';
if (mb_strlen($message) < 10)     $errors['message'] = 'Message must be at least 10 characters.';
if ($errors) respond(422, ['ok' => false, 'errors' => $errors]);

rate_limit('contact');

save_row('contact-messages.csv', [
    'received' => gmdate('Y-m-d H:i:s') . ' UTC',
    'name'     => $name,
    'email'    => $email,
    'topic'    => $topic,
    'message'  => $message,
]);

notify("New message: $topic", "From: $name <$email>\nTopic: $topic\n\n$message", $email);

respond(200, ['ok' => true]);
