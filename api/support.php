<?php
require_once __DIR__ . '/common.php';

$method = $_SERVER['REQUEST_METHOD'];
$items = read_json_data('support', []);

if ($method === 'GET') {
    respond(['ok' => true, 'data' => $items]);
}

if ($method === 'POST') {
    $input = get_json_input();
    $entry = [
        'id' => 'sup-' . uniqid(),
        'fund' => trim($input['fund'] ?? 'Alumni Scholarship & Welfare Fund'),
        'name' => trim($input['name'] ?? ''),
        'email' => trim($input['email'] ?? ''),
        'phone' => trim($input['phone'] ?? ''),
        'amount' => trim((string)($input['amount'] ?? '')),
        'channel' => trim($input['channel'] ?? 'Bank Transfer / WhatsApp'),
        'note' => trim($input['note'] ?? ''),
        'createdAt' => date('c')
    ];
    if (!$entry['name'] || !$entry['amount']) {
        respond(['ok' => false, 'error' => 'Name and support amount are required'], 400);
    }
    array_unshift($items, $entry);
    write_json_data('support', $items);
    respond(['ok' => true, 'entry' => $entry]);
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
