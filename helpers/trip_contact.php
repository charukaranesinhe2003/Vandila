<?php
function vt_trip_contact_config(): array
{
    return [
        'whatsappNumber' => '94776288279',
        'wechatId'       => 'Vandila Tours',
        'wechatQr'       => 'assets/images/wechat-qr.webp',
        'companyName'    => 'Vandila Tours',
    ];
}

function vt_trip_contact_message(array $payload): string
{
    $lines = [];
    $title = trim((string)($payload['title'] ?? 'Trip Request'));
    $lines[] = '*Vandila Tours - ' . $title . '*';

    foreach (($payload['fields'] ?? []) as $label => $value) {
        if (is_array($value)) {
            $value = implode(', ', array_filter($value, fn($item) => trim((string)$item) !== ''));
        }
        $value = trim((string)$value);
        if ($value !== '') {
            $lines[] = $label . ': ' . $value;
        }
    }

    $notes = trim((string)($payload['notes'] ?? ''));
    if ($notes !== '') {
        $lines[] = 'Notes: ' . $notes;
    }

    return implode("\n", $lines);
}
