<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';
function fail(string $message): never { header('Location: index.php?error=' . rawurlencode($message) . '#booking'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
if (!empty($_POST['website'] ?? '')) { header('Location: index.php?sent=1#booking'); exit; }
$from = trim((string)($_POST['from'] ?? ''));
$to = trim((string)($_POST['to'] ?? ''));
$date = trim((string)($_POST['trip_date'] ?? ''));
$passengers = (int)($_POST['passengers'] ?? 0);
$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$comment = trim((string)($_POST['comment'] ?? ''));
if ($from === '' || $to === '' || $date === '' || $name === '' || $phone === '' || $passengers < 1 || $passengers > 8) fail('Пожалуйста, заполните обязательные поля корректно.');
if (empty($_POST['personal_consent']) || empty($_POST['transfer_consent'])) fail('Для отправки заявки необходимо дать обязательные согласия.');
$tripDate = DateTime::createFromFormat('Y-m-d', $date);
if (!$tripDate || $tripDate->format('Y-m-d') !== $date || $tripDate < new DateTime('today')) fail('Укажите корректную дату поездки.');
foreach ([$from,$to,$name,$phone,$comment] as $v) {
  $length = function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v);
  if ($length > 1200) fail('Слишком длинное значение поля.');
}
$subject = 'Новая заявка MICRO TRANS';
$body = "Новая заявка на пассажирскую перевозку\n\nОткуда: {$from}\nКуда: {$to}\nДата: {$date}\nПассажиров: {$passengers}\nИмя: {$name}\nТелефон: {$phone}\nКомментарий: {$comment}\n\nСогласие на обработку: да\nСогласие на передачу подрядчикам: да\nРекламные сообщения: " . (!empty($_POST['marketing_consent']) ? 'да' : 'нет') . "\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'не определён') . "\nВремя сервера: " . date(DATE_ATOM);
$toEmail = (string)$config['mail_to'];
$fromEmail = (string)$config['mail_from'];
if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL) || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL) || str_contains($toEmail, 'CHANGE-ME')) fail('Почта сайта ещё не настроена. Позвоните нам по телефону.');
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = "From: {$fromEmail}\r\n" . "MIME-Version: 1.0\r\n" . "Content-Type: text/plain; charset=UTF-8\r\n" . "X-Mailer: PHP/" . phpversion();
if (!mail($toEmail, $encodedSubject, $body, $headers)) fail('Не удалось отправить заявку. Попробуйте позвонить нам.');
header('Location: index.php?sent=1#booking');
