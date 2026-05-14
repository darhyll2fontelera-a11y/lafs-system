<?php
// ============================================================
//  mark_notifications_read.php
//  AJAX endpoint — called by dashboard.php JS when user
//  clicks "Mark all read" OR when a single notif is clicked.
//
//  POST body (JSON):
//    { "action": "all" }                   → mark all read
//    { "action": "one", "id": 12 }         → mark one read
//    { "action": "delete", "id": 12 }      → delete one
//    { "action": "clear" }                 → delete all
// ============================================================

require "auth_check.php";   // session_start + login guard
require "notif_helper.php"; // DB helpers

header('Content-Type: application/json');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Parse JSON body
$body   = json_decode(file_get_contents('php://input'), true);
$action = trim($body['action'] ?? '');
$uid    = (int) $_SESSION['user_id'];

switch ($action) {

    case 'all':
        $ok = notif_mark_all_read($uid);
        echo json_encode(['success' => $ok]);
        break;

    case 'one':
        $id = (int)($body['id'] ?? 0);
        if (!$id) { echo json_encode(['success' => false, 'error' => 'Missing id']); break; }
        $ok = notif_mark_one_read($id, $uid);
        echo json_encode(['success' => $ok]);
        break;

    case 'delete':
        $id = (int)($body['id'] ?? 0);
        if (!$id) { echo json_encode(['success' => false, 'error' => 'Missing id']); break; }
        $ok = notif_delete($id, $uid);
        echo json_encode(['success' => $ok]);
        break;

    case 'clear':
        $ok = notif_clear_all($uid);
        echo json_encode(['success' => $ok]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
