<?php
require_once __DIR__ . '/common.php';

$method = $_SERVER['REQUEST_METHOD'];
$items = read_json_data('contacts', []);

if ($method === 'GET') {
    respond(['ok' => true, 'data' => $items]);
}

if ($method === 'POST') {
    $input = get_json_input();
    $entry = [
        'id' => 'msg-' . uniqid(),
        'type' => trim($input['type'] ?? 'General Inquiry'),
        'name' => trim($input['name'] ?? ''),
        'email' => trim($input['email'] ?? ''),
        'phone' => trim($input['phone'] ?? ''),
        'subject' => trim($input['subject'] ?? ''),
        'message' => trim($input['message'] ?? ''),
        'createdAt' => date('c')
    ];
    if (!$entry['name'] || !$entry['email'] || !$entry['message']) {
        respond(['ok' => false, 'error' => 'Name, email, and message are required'], 400);
    }
    array_unshift($items, $entry);
    write_json_data('contacts', $items);
    respond(['ok' => true, 'entry' => $entry]);
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
