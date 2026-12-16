<?php
require_once __DIR__ . '/common.php';

$method = $_SERVER['REQUEST_METHOD'];
$store = read_json_data('members', ['batches' => [], 'members' => []]);

if ($method === 'GET') {
    respond(['ok' => true, 'data' => $store]);
}

if ($method === 'POST') {
    $input = get_json_input();
    $action = $input['action'] ?? 'upload_batch';

    if ($action === 'upload_batch') {
        $rows = $input['members'] ?? [];
        $fileName = trim($input['fileName'] ?? 'members.xlsx');
        if (!is_array($rows) || count($rows) === 0) {
            respond(['ok' => false, 'error' => 'No valid member rows provided'], 400);
        }

        $batchId = 'batch-' . date('YmdHis');
        $cleanRows = [];
        foreach ($rows as $r) {
            if (!is_array($r)) continue;
            $email = trim((string)($r['email'] ?? ''));
            if (!$email) continue;
            $row = $r;
            $row['name'] = trim((string)($r['name'] ?? ''));
            $row['email'] = $email;
            $row['batchId'] = $batchId;
            $row['welcomeSent'] = false;
            $row['uploadedAt'] = date('c');
            $cleanRows[] = $row;
        }

        if (count($cleanRows) === 0) {
            respond(['ok' => false, 'error' => 'No rows with valid email addresses found'], 400);
        }

        array_unshift($store['batches'], [
            'batchId' => $batchId,
            'fileName' => $fileName,
            'count' => count($cleanRows),
            'uploadedAt' => date('c'),
            'welcomeSent' => false
        ]);

        // Merge into members list
        foreach ($cleanRows as $cr) {
            array_unshift($store['members'], $cr);
        }

        write_json_data('members', $store);
        respond(['ok' => true, 'batchId' => $batchId, 'uploaded' => $cleanRows, 'data' => $store]);
    }

    if ($action === 'send_welcome') {
        $batchId = $input['batchId'] ?? '';
        $sentCount = 0;
        foreach ($store['members'] as &$m) {
            if (!$batchId || ($m['batchId'] ?? '') === $batchId) {
                $m['welcomeSent'] = true;
                $m['sentAt'] = date('c');
                $sentCount++;
            }
        }
        foreach ($store['batches'] as &$b) {
            if (!$batchId || ($b['batchId'] ?? '') === $batchId) {
                $b['welcomeSent'] = true;
                $b['sentAt'] = date('c');
            }
        }
        write_json_data('members', $store);
        respond(['ok' => true, 'sentCount' => $sentCount, 'data' => $store]);
    }

    respond(['ok' => false, 'error' => 'Unknown action'], 400);
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
