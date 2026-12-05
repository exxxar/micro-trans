<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';

function fail(string $message): never {
    header('Location: index.php?error=' . rawurlencode($message) . '#booking');
    exit;
}

/**
 * Отправка сообщения через Telegram Bot API.
 * Возвращает true при успехе, false при любой ошибке (не критично).
 */
function sendTelegram(string $token, string $chatId, string $text): bool {
    if ($token === '' || $chatId === '' || str_contains($token, 'CHANGE-ME')) {
        return false;
    }
    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $payload = [
        'chat_id'    => $chatId,
        'text'       => $text,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true,
    ];
    $context = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n"
                . "User-Agent: MICRO-TRANS-Site/1.0\r\n",
            'content' => http_build_query($payload),
            'timeout' => 10,
            'ignore_errors' => true,
        ],
    ]);
    $response = @file_get_contents($url, false, $context);
    if ($response === false) return false;
    $data = json_decode($response, true);
    return isset($data['ok']) && $data['ok'] === true;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Honeypot — если заполнено, значит бот, просто показываем успех
if (!empty($_POST['website'] ?? '')) {
    header('Location: index.php?sent=1#booking');
    exit;
}

$from       = trim((string)($_POST['from'] ?? ''));
$to         = trim((string)($_POST['to'] ?? ''));
$date       = trim((string)($_POST['trip_date'] ?? ''));
$passengers = (int)($_POST['passengers'] ?? 0);
$name       = trim((string)($_POST['name'] ?? ''));
$phone      = trim((string)($_POST['phone'] ?? ''));
$comment    = trim((string)($_POST['comment'] ?? ''));

if ($from === '' || $to === '' || $date === '' || $name === '' || $phone === '' || $passengers < 1 || $passengers > 8) {
    fail('Пожалуйста, заполните обязательные поля корректно.');
}
if (empty($_POST['personal_consent']) || empty($_POST['transfer_consent'])) {
    fail('Для отправки заявки необходимо дать обязательные согласия.');
}

$tripDate = DateTime::createFromFormat('Y-m-d', $date);
if (!$tripDate || $tripDate->format('Y-m-d') !== $date || $tripDate < new DateTime('today')) {
    fail('Укажите корректную дату поездки.');
}

foreach ([$from, $to, $name, $phone, $comment] as $v) {
    $length = function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v);
    if ($length > 1200) fail('Слишком длинное значение поля.');
}

/* ---------- Email ---------- */
$subject = 'Новая заявка MICRO TRANS';
$body = "Новая заявка на пассажирскую перевозку\n\n"
    . "Откуда: {$from}\nКуда: {$to}\nДата: {$date}\nПассажиров: {$passengers}\n"
    . "Имя: {$name}\nТелефон: {$phone}\nКомментарий: {$comment}\n\n"
    . "Согласие на обработку: да\nСогласие на передачу подрядчикам: да\n"
    . "Рекламные сообщения: " . (!empty($_POST['marketing_consent']) ? 'да' : 'нет') . "\n"
    . "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'не определён') . "\n"
    . "Время сервера: " . date(DATE_ATOM);

$toEmail   = (string)$config['mail_to'];
$fromEmail = (string)$config['mail_from'];
if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL) || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL) || str_contains($toEmail, 'CHANGE-ME')) {
    fail('Почта сайта ещё не настроена. Позвоните нам по телефону.');
}

$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = "From: {$fromEmail}\r\n"
    . "MIME-Version: 1.0\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n"
    . "X-Mailer: PHP/" . phpversion();

$emailSent = @mail($toEmail, $encodedSubject, $body, $headers);

/* ---------- Telegram ---------- */
$telegramText =
    "<b>🚐 Новая заявка MICRO TRANS</b>\n\n"
    . "<b>📍 Откуда:</b> " . htmlspecialchars($from, ENT_QUOTES, 'UTF-8') . "\n"
    . "<b>🏁 Куда:</b> " . htmlspecialchars($to, ENT_QUOTES, 'UTF-8') . "\n"
    . "<b>📅 Дата:</b> " . htmlspecialchars($date, ENT_QUOTES, 'UTF-8') . "\n"
    . "<b>👥 Пассажиров:</b> {$passengers}\n"
    . "<b>👤 Имя:</b> " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "\n"
    . "<b>📞 Телефон:</b> " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "\n"
    . "<b>💬 Комментарий:</b> " . htmlspecialchars($comment ?: '—', ENT_QUOTES, 'UTF-8') . "\n\n"
    . "✅ Обработка данных: да\n"
    . "✅ Передача подрядчикам: да\n"
    . "📢 Реклама: " . (!empty($_POST['marketing_consent']) ? 'да' : 'нет') . "\n"
    . "🌐 IP: " . htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? '—', ENT_QUOTES, 'UTF-8') . "\n"
    . "🕒 " . date('d.m.Y H:i:s');

$telegramSent = sendTelegram(
    (string)($config['telegram_bot_token'] ?? ''),
    (string)($config['telegram_chat_id']   ?? ''),
    $telegramText
);

/* ---------- Логирование (опционально) ---------- */
// Если хотите писать в файл, когда Telegram не дошёл:
if (!$telegramSent) {
    @file_put_contents(
        __DIR__ . '/telegram_errors.log',
        date(DATE_ATOM) . " | chat_id=" . ($config['telegram_chat_id'] ?? '') . " | text=" . $telegramText . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

/* ---------- Редирект ---------- */
// Показываем успех, если ушёл хотя бы email (Telegram — дополнительный канал)
if ($emailSent) {
    header('Location: index.php?sent=1#booking');
    exit;
}

// Если email не ушёл, но Telegram дошёл — всё равно считаем заявку принятой
if ($telegramSent) {
    header('Location: index.php?sent=1#booking');
    exit;
}

fail('Не удалось отправить заявку. Попробуйте позвонить нам.');