<?php
require_once __DIR__ . '/common.php';

$method = $_SERVER['REQUEST_METHOD'];
$items = read_json_data('orders', []);

if ($method === 'GET') {
    respond(['ok' => true, 'data' => $items]);
}

if ($method === 'POST') {
    $input = get_json_input();
    $entry = [
        'id' => 'ord-' . uniqid(),
        'customerName' => trim($input['customerName'] ?? ''),
        'email' => trim($input['email'] ?? ''),
        'phone' => trim($input['phone'] ?? ''),
        'chapter' => trim($input['chapter'] ?? ''),
        'channel' => trim($input['channel'] ?? 'WhatsApp'),
        'items' => $input['items'] ?? [],
        'total' => (float)($input['total'] ?? 0),
        'createdAt' => date('c')
    ];
    if (!$entry['customerName'] || !$entry['phone'] || empty($entry['items'])) {
        respond(['ok' => false, 'error' => 'Customer name, phone, and at least one item are required'], 400);
    }
    array_unshift($items, $entry);
    write_json_data('orders', $items);
    respond(['ok' => true, 'entry' => $entry]);
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
