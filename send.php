<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';

function redirectWithError(string $message): never
{
    header('Location: index.php?error=' . rawurlencode($message) . '#booking');
    exit;
}

function logMailEvent(string $message): void
{
    @file_put_contents(
        __DIR__ . '/mail_errors.log',
        date(DATE_ATOM) . ' | ' . $message . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

/** Преобразует домен email в ASCII/Punycode для совместимости с PHP mail(). */
function normalizeEmail(string $email, string $siteUrl = ''): string
{
    $email = trim($email);
    if (substr_count($email, '@') !== 1) {
        return '';
    }

    [$local, $domain] = explode('@', $email, 2);
    if ($local === '' || $domain === '') {
        return '';
    }

    // Если доступно расширение intl — конвертируем любой IDN-домен.
    if (preg_match('/[^\x20-\x7E]/', $domain)) {
        if (function_exists('idn_to_ascii')) {
            $flags = defined('IDNA_DEFAULT') ? IDNA_DEFAULT : 0;
            $variant = defined('INTL_IDNA_VARIANT_UTS46') ? INTL_IDNA_VARIANT_UTS46 : 0;
            $asciiDomain = idn_to_ascii($domain, $flags, $variant);
            if ($asciiDomain === false) {
                return '';
            }
            $domain = $asciiDomain;
        } else {
            // Резервный вариант для домена сайта, если intl не установлен.
            $siteHost = parse_url($siteUrl, PHP_URL_HOST);
            if (!$siteHost) {
                return '';
            }
            $domain = (string)$siteHost;
        }
    }

    return $local . '@' . strtolower($domain);
}

/** Отправляет сообщение в Telegram через cURL (с безопасным stream fallback). */
function sendTelegram(string $token, string $chatId, string $text): bool
{
    if ($token === '' || $chatId === '' || str_contains($token, 'CHANGE-ME')) {
        logMailEvent('Telegram не настроен: отсутствует token или chat_id');
        return false;
    }

    $url = 'https://api.telegram.org/bot' . $token . '/sendMessage';
    $payload = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true,
    ];
    $postFields = http_build_query($payload);
    $response = false;
    $httpStatus = 0;

    // Предпочтительный способ: cURL. Он не зависит от allow_url_fopen.
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'User-Agent: MICRO-TRANS-Site/1.1',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $curlResponse = curl_exec($ch);
        $httpStatus = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($curlResponse === false) {
            $curlError = curl_error($ch);
            $curlErrno = curl_errno($ch);
            logMailEvent('Telegram cURL transport error; errno=' . $curlErrno . '; HTTP=' . $httpStatus . '; details=' . $curlError);
        } else {
            $response = $curlResponse;
        }
        curl_close($ch);
    } else {
        // Резервный способ для хостинга без расширения cURL.
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\nUser-Agent: MICRO-TRANS-Site/1.1\r\n",
                'content' => $postFields,
                'timeout' => 20,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $streamResponse = @file_get_contents($url, false, $context);
        foreach (($http_response_header ?? []) as $headerLine) {
            if (preg_match('~^HTTP/\\S+\\s+(\\d{3})~i', $headerLine, $matches)) {
                $httpStatus = (int)$matches[1];
            }
        }
        if ($streamResponse === false) {
            $lastError = error_get_last();
            logMailEvent('Telegram stream transport error (cURL extension is unavailable); HTTP=' . $httpStatus . '; details=' . ($lastError['message'] ?? 'no details'));
        } else {
            $response = $streamResponse;
        }
    }

    if ($response === false) {
        return false;
    }

    $data = json_decode($response, true);
    if (!is_array($data) || ($data['ok'] ?? false) !== true) {
        $description = is_array($data) ? (string)($data['description'] ?? 'Unknown Telegram API error') : 'Invalid JSON response';
        logMailEvent('Telegram API error; HTTP=' . $httpStatus . '; description=' . $description . '; response=' . substr($response, 0, 1500));
        return false;
    }

    logMailEvent('Telegram delivered successfully; HTTP=' . $httpStatus . '; message_id=' . (string)($data['result']['message_id'] ?? 'unknown'));
    return true;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Honeypot: скрытое поле должно оставаться пустым.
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
$noLuggage  = !empty($_POST['no_baggage']) || !empty($_POST['no_luggage']);

if ($from === '' || $to === '' || $date === '' || $name === '' || $phone === '' || $passengers < 1 || $passengers > 8) {
    redirectWithError('Пожалуйста, заполните обязательные поля корректно.');
}

$phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';
if (strlen($phoneDigits) === 11 && $phoneDigits[0] === '8') {
    $phoneDigits[0] = '7';
}
if (strlen($phoneDigits) !== 11 || $phoneDigits[0] !== '7') {
    redirectWithError('Укажите телефон в формате +7 (XXX) XXX-XX-XX.');
}
$phone = '+7 (' . substr($phoneDigits, 1, 3) . ') ' . substr($phoneDigits, 4, 3) . '-' . substr($phoneDigits, 7, 2) . '-' . substr($phoneDigits, 9, 2);

if (empty($_POST['personal_consent']) || empty($_POST['transfer_consent'])) {
    redirectWithError('Для отправки заявки необходимо дать обязательные согласия.');
}

$tripDate = DateTime::createFromFormat('!Y-m-d', $date);
$dateErrors = DateTime::getLastErrors();
if (
    !$tripDate ||
    ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) ||
    $tripDate->format('Y-m-d') !== $date ||
    $tripDate < new DateTime('today')
) {
    redirectWithError('Укажите корректную дату поездки.');
}

foreach ([$from, $to, $name, $phone, $comment] as $value) {
    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    if ($length > 1200) {
        redirectWithError('Слишком длинное значение поля.');
    }
}

// Не допускаем управляющие символы в данных, которые попадут в текст письма/сообщения.
$clean = static function (string $value): string {
    return str_replace(["\r", "\n", "\0"], ' ', $value);
};
$from = $clean($from);
$to = $clean($to);
$name = $clean($name);
$phone = $clean($phone);
$comment = $clean($comment);

$marketingConsent = !empty($_POST['marketing_consent']) ? 'да' : 'нет';
$luggageStatus = $noLuggage ? 'Нет багажа' : 'Багаж есть / требуется уточнение';
$ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'не определён');
$timestamp = date('d.m.Y H:i:s');

// Формируем Telegram-сообщение независимо от состояния почтовых настроек.
$telegramText =
    "<b>🚐 Новая заявка MICRO TRANS</b>\n\n" .
    '<b>📍 Откуда:</b> ' . htmlspecialchars($from, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    '<b>🏁 Куда:</b> ' . htmlspecialchars($to, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    '<b>📅 Дата:</b> ' . htmlspecialchars($date, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    "<b>👥 Пассажиров:</b> {$passengers}\n" .
    '<b>👤 Имя:</b> ' . htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    '<b>📞 Телефон:</b> ' . htmlspecialchars($phone, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    '<b>🧳 Багаж:</b> ' . htmlspecialchars($luggageStatus, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    '<b>💬 Комментарий:</b> ' . htmlspecialchars($comment !== '' ? $comment : '—', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n\n" .
    "✅ Обработка данных: да\n" .
    "✅ Передача подрядчикам: да\n" .
    "📢 Реклама: {$marketingConsent}\n" .
    '🌐 IP: ' . htmlspecialchars($ip, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "\n" .
    '🕒 ' . $timestamp;

$telegramSent = sendTelegram(
    (string)($config['telegram_bot_token'] ?? ''),
    (string)($config['telegram_chat_id'] ?? ''),
    $telegramText
);

// Пытаемся отправить email отдельно. Ошибка email не отменяет доставку в Telegram.
$siteUrl = (string)($config['site_url'] ?? '');
$toEmail = normalizeEmail((string)($config['mail_to'] ?? ''), $siteUrl);
$fromEmail = normalizeEmail((string)($config['mail_from'] ?? ''), $siteUrl);
$emailSent = false;

if (
    $toEmail !== '' &&
    $fromEmail !== '' &&
    filter_var($toEmail, FILTER_VALIDATE_EMAIL) &&
    filter_var($fromEmail, FILTER_VALIDATE_EMAIL)
) {
    $subject = 'Новая заявка MICRO TRANS';
    $body =
        "Новая заявка на пассажирскую перевозку\n\n" .
        "Откуда: {$from}\n" .
        "Куда: {$to}\n" .
        "Дата: {$date}\n" .
        "Пассажиров: {$passengers}\n" .
        "Имя: {$name}\n" .
        "Телефон: {$phone}\n" .
        "Багаж: {$luggageStatus}\n" .
        'Комментарий: ' . ($comment !== '' ? $comment : '—') . "\n\n" .
        "Согласие на обработку: да\n" .
        "Согласие на передачу подрядчикам: да\n" .
        "Рекламные сообщения: {$marketingConsent}\n" .
        "IP: {$ip}\n" .
        'Время сервера: ' . date(DATE_ATOM);

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $headers = [
        'From' => $fromEmail,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'X-Mailer' => 'PHP/' . phpversion(),
    ];
    $headerLines = [];
    foreach ($headers as $key => $value) {
        $headerLines[] = $key . ': ' . $value;
    }

    $emailSent = @mail($toEmail, $encodedSubject, $body, implode("\r\n", $headerLines));
    if (!$emailSent) {
        logMailEvent("PHP mail() вернул false. to={$toEmail}, from={$fromEmail}");
    }
} else {
    logMailEvent('Email не отправлен: некорректные mail_to/mail_from в config.php');
}

// Достаточно успешной доставки хотя бы в один канал.
if ($telegramSent || $emailSent) {
    header('Location: index.php?sent=1#booking');
    exit;
}

redirectWithError('Не удалось отправить заявку. Попробуйте позвонить нам по телефону.');
