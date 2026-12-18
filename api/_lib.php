<?php
// Shared helpers for the contact and newsletter form endpoints.
// Submissions are saved to /storage (blocked from the web by storage/.htaccess)
// and, if NOTIFY_EMAIL is set and the server can send mail, emailed to you as well.

const NOTIFY_EMAIL = '';          // e.g. 'you@yourdomain.com' to get an email for each submission
const STORAGE_DIR  = __DIR__ . '/../storage';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../includes/compat.php';

function respond(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function require_post(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        respond(405, ['ok' => false, 'error' => 'Method not allowed.']);
    }
    // Spam trap: real visitors never see or fill the hidden "website" field.
    if (!empty($_POST['website'])) {
        respond(200, ['ok' => true]);
    }
}

function field(string $name, int $max): string {
    $v = trim((string)($_POST[$name] ?? ''));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    return mb_substr($v, 0, $max);
}

function valid_email(string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Make sure the storage folder exists and is always blocked from the web,
// even if storage/.htaccess was not uploaded with the site.
function ensure_storage(): bool {
    if (!is_dir(STORAGE_DIR) && !@mkdir(STORAGE_DIR, 0750, true)) return false;
    $guard = STORAGE_DIR . '/.htaccess';
    if (!is_file($guard)) @file_put_contents($guard, "Require all denied\n");
    $index = STORAGE_DIR . '/index.html';
    if (!is_file($index)) @file_put_contents($index, '');
    return true;
}

// Simple per IP rate limit: at most $max submissions per $window seconds.
function rate_limit(string $bucket, int $max = 5, int $window = 600): void {
    ensure_storage();
    $file = STORAGE_DIR . '/.rate-' . $bucket . '.json';
    $ip = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . $bucket);
    $now = time();
    $data = is_file($file) ? (json_decode((string)file_get_contents($file), true) ?: []) : [];
    foreach ($data as $k => $times) {
        $data[$k] = array_values(array_filter($times, fn($t) => $t > $now - $window));
        if (!$data[$k]) unset($data[$k]);
    }
    if (count($data[$ip] ?? []) >= $max) {
        respond(429, ['ok' => false, 'error' => 'Too many attempts. Please try again later.']);
    }
    $data[$ip][] = $now;
    @file_put_contents($file, json_encode($data), LOCK_EX);
}

function save_row(string $file, array $row): void {
    if (!ensure_storage()) {
        respond(500, ['ok' => false, 'error' => 'Could not save your submission.']);
    }
    $path = STORAGE_DIR . '/' . $file;
    $isNew = !is_file($path);
    $fh = fopen($path, 'ab');
    if (!$fh) respond(500, ['ok' => false, 'error' => 'Could not save your submission.']);
    flock($fh, LOCK_EX);
    if ($isNew) fputcsv($fh, array_keys($row));
    // Stop spreadsheet formula injection when the CSV is opened in Excel.
    fputcsv($fh, array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, $row));
    flock($fh, LOCK_UN);
    fclose($fh);
}

function notify(string $subject, string $body, string $replyTo = ''): void {
    if (NOTIFY_EMAIL === '') return;
    $headers = 'Content-Type: text/plain; charset=utf-8';
    if ($replyTo !== '' && valid_email($replyTo)) $headers .= "\r\nReply-To: " . $replyTo;
    @mail(NOTIFY_EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}
