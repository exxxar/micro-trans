<?php
// Перед запуском заполните реальные данные оператора и почтового ящика.
return [
    'site_url' => 'https://example.com/',
    'email' => 'CHANGE-ME@example.com',
    'mail_to' => 'CHANGE-ME@example.com',
    'mail_from' => 'noreply@example.com',
    'operator_name' => 'ООО «УКАЖИТЕ ПОЛНОЕ ЮРИДИЧЕСКОЕ НАИМЕНОВАНИЕ»',
    'operator_address' => 'УКАЖИТЕ ЮРИДИЧЕСКИЙ АДРЕС',
    'operator_inn' => 'УКАЖИТЕ ИНН',
    'privacy_email' => 'CHANGE-ME@example.com',

    // 👇 Добавьте эти две строки:
    'telegram_bot_token' => '1234567890:AAHxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', // токен от @BotFather
    'telegram_chat_id' => '-1001234567890', // ID канала/чата (канал начинается с -100)
];
