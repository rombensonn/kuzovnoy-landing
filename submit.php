<?php
declare(strict_types=1);

session_start();

$config = require __DIR__ . '/config.php';

function redirect_with_flash(string $status, array $payload = []): never
{
    $_SESSION['form_flash'] = ['status' => $status] + $payload;
    header('Location: /#lead-form', true, 303);
    exit;
}

function clean_text(string $value, int $maxLength = 500): string
{
    $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    return mb_substr($value, 0, $maxLength);
}

function is_valid_phone(string $phone): bool
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return strlen($digits) >= 10 && strlen($digits) <= 15;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /', true, 303);
    exit;
}

$postedToken = (string)($_POST['csrf_token'] ?? '');
$sessionToken = (string)($_SESSION['csrf_token'] ?? '');
if ($postedToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $postedToken)) {
    redirect_with_flash('error', [
        'message' => 'Сессия формы истекла. Обновите страницу и отправьте заявку ещё раз.',
    ]);
}

if (trim((string)($_POST['website'] ?? '')) !== '') {
    redirect_with_flash('success', [
        'message' => 'Спасибо! Заявка принята.',
    ]);
}

$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateKey = hash('sha256', $ip . '|' . date('Y-m-d-H'));
$rateFile = $dataDir . '/rate-limit.json';
$rateData = [];
if (is_file($rateFile)) {
    $decoded = json_decode((string)file_get_contents($rateFile), true);
    $rateData = is_array($decoded) ? $decoded : [];
}
$rateData = array_filter($rateData, static fn ($entry) => is_array($entry) && (($entry['time'] ?? 0) > time() - 3600));
$rateData[$rateKey] = [
    'count' => (int)($rateData[$rateKey]['count'] ?? 0) + 1,
    'time' => time(),
];
file_put_contents($rateFile, json_encode($rateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

if ($rateData[$rateKey]['count'] > 5) {
    redirect_with_flash('error', [
        'message' => 'Слишком много отправок за короткое время. Позвоните нам или попробуйте позже.',
    ]);
}

$name = clean_text((string)($_POST['name'] ?? ''), 80);
$phone = clean_text((string)($_POST['phone'] ?? ''), 40);
$service = clean_text((string)($_POST['service'] ?? ''), 120);
$comment = clean_text((string)($_POST['comment'] ?? ''), 800);
$consent = isset($_POST['consent']);

$old = compact('name', 'phone', 'service', 'comment');

if ($name === '' || !is_valid_phone($phone) || $service === '' || !$consent) {
    redirect_with_flash('error', [
        'message' => 'Проверьте имя, телефон, услугу и согласие на обработку данных.',
        'old' => $old,
    ]);
}

$lead = [
    'created_at' => date('c'),
    'name' => $name,
    'phone' => $phone,
    'service' => $service,
    'comment' => $comment,
    'ip_hash' => hash('sha256', $ip),
];

$csvFile = $dataDir . '/leads.csv';
$csv = fopen($csvFile, 'ab');
if ($csv !== false) {
    if (filesize($csvFile) === 0) {
        fputcsv($csv, array_keys($lead), ',', '"', '');
    }
    fputcsv($csv, array_values($lead), ',', '"', '');
    fclose($csv);
}

$email = (string)$config['lead_email'];
$mailSent = false;
if (filter_var($email, FILTER_VALIDATE_EMAIL) && !str_ends_with($email, '@example.com')) {
    $subject = 'Заявка с сайта Кузовной';
    $body = "Новая заявка с лендинга\n\n"
        . "Имя: {$name}\n"
        . "Телефон: {$phone}\n"
        . "Услуга: {$service}\n"
        . "Комментарий: {$comment}\n"
        . "Дата: {$lead['created_at']}\n";
    $headers = [
        'From: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'),
        'Content-Type: text/plain; charset=UTF-8',
    ];
    $mailSent = mail($email, $subject, $body, implode("\r\n", $headers));
}

unset($_SESSION['csrf_token']);

redirect_with_flash('success', [
    'message' => $mailSent
        ? 'Спасибо! Заявка отправлена, скоро свяжемся с вами.'
        : 'Спасибо! Заявка сохранена. Для срочной записи позвоните по телефону на сайте.',
]);
