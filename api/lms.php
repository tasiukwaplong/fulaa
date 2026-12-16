<?php
require_once __DIR__ . '/common.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = read_json_data('lms', [
    'recordedCalls' => [],
    'liveClasses' => [],
    'courseTitle' => 'FULAA Executive Leadership & Digital Readiness Certificate'
]);

if ($method === 'GET') {
    respond(['ok' => true, 'data' => $data]);
}

if ($method === 'POST') {
    $input = get_json_input();
    $action = $input['action'] ?? '';

    if ($action === 'add_recorded') {
        $item = [
            'id' => 'rec-' . uniqid(),
            'title' => trim($input['title'] ?? ''),
            'speaker' => trim($input['speaker'] ?? ''),
            'duration' => trim($input['duration'] ?? '45 mins'),
            'date' => trim($input['date'] ?? date('Y-m-d')),
            'category' => trim($input['category'] ?? 'General'),
            'videoUrl' => trim($input['videoUrl'] ?? ''),
            'description' => trim($input['description'] ?? '')
        ];
        if (!$item['title']) respond(['ok' => false, 'error' => 'Title is required'], 400);
        array_unshift($data['recordedCalls'], $item);
        write_json_data('lms', $data);
        respond(['ok' => true, 'item' => $item, 'data' => $data]);
    }

    if ($action === 'add_live') {
        $item = [
            'id' => 'live-' . uniqid(),
            'title' => trim($input['title'] ?? ''),
            'instructor' => trim($input['instructor'] ?? ''),
            'date' => trim($input['date'] ?? date('Y-m-d')),
            'time' => trim($input['time'] ?? '6:00 PM WAT'),
            'platform' => trim($input['platform'] ?? 'Zoom'),
            'meetingLink' => trim($input['meetingLink'] ?? 'https://meet.google.com/fulaa-lms'),
            'seats' => (int)($input['seats'] ?? 150),
            'registrations' => 0,
            'description' => trim($input['description'] ?? '')
        ];
        if (!$item['title']) respond(['ok' => false, 'error' => 'Title is required'], 400);
        array_unshift($data['liveClasses'], $item);
        write_json_data('lms', $data);
        respond(['ok' => true, 'item' => $item, 'data' => $data]);
    }

    if ($action === 'delete_recorded') {
        $id = $input['id'] ?? '';
        $data['recordedCalls'] = array_values(array_filter($data['recordedCalls'], fn($x) => ($x['id'] ?? '') !== $id));
        write_json_data('lms', $data);
        respond(['ok' => true, 'data' => $data]);
    }

    if ($action === 'delete_live') {
        $id = $input['id'] ?? '';
        $data['liveClasses'] = array_values(array_filter($data['liveClasses'], fn($x) => ($x['id'] ?? '') !== $id));
        write_json_data('lms', $data);
        respond(['ok' => true, 'data' => $data]);
    }

    if ($action === 'register_live') {
        $id = $input['id'] ?? '';
        foreach ($data['liveClasses'] as &$cls) {
            if (($cls['id'] ?? '') === $id) {
                $cls['registrations'] = ($cls['registrations'] ?? 0) + 1;
            }
        }
        write_json_data('lms', $data);
        respond(['ok' => true, 'data' => $data]);
    }

    respond(['ok' => false, 'error' => 'Unknown action'], 400);
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
