<?php
// ============================================================
//  get_notifications.php
//  AJAX polling endpoint — called every 15s by dashboard/notifications
//  GET  ?limit=20   → returns latest N notifications + unread count
// ============================================================

require "auth_check.php";
require "notif_helper.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false]);
    exit;
}

// Support both student_number and user_id session keys
$uid   = (int) ($_SESSION['user_id'] ?? $_SESSION['student_number'] ?? 0);
$limit = max(1, min(50, (int)($_GET['limit'] ?? 20)));

$notifications = notif_fetch($uid, $limit);
$unread        = notif_unread_count($uid);

// Enrich each notification with display helpers
foreach ($notifications as &$n) {
    $n['icon']     = notif_icon($n['type'], $n['message']);
    $n['time_ago'] = notif_time_ago($n['created_at']);
    $n['date_fmt'] = date("M j, Y g:i A", strtotime($n['created_at']));
}
unset($n);

echo json_encode([
    'success'       => true,
    'unread_count'  => $unread,
    'notifications' => $notifications,
]);
