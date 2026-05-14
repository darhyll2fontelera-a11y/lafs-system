<?php
// ============================================================
//  notif_helper.php  —  reusable notification utilities
//  Include this wherever you need to create or fetch notifs:
//      require "notif_helper.php";
// ============================================================

require_once "db.php"; // PDO connection ($pdo)

// ------------------------------------------------------------
//  CREATE a notification for one specific user
// ------------------------------------------------------------
function notif_create(int $user_id, string $message, string $type = 'general', int $ref_id = 0, string $actor = 'Admin'): bool {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, actor, message, type, ref_id)
        VALUES (:uid, :actor, :msg, :type, :ref)
    ");
    return $stmt->execute([
        ':uid'   => $user_id,
        ':actor' => $actor,
        ':msg'   => $message,
        ':type'  => $type,
        ':ref'   => $ref_id ?: null,
    ]);
}

// ------------------------------------------------------------
//  CREATE a notification for ALL students at once
// ------------------------------------------------------------
function notif_broadcast(string $message, string $type = 'general', int $ref_id = 0, string $actor = 'Admin'): bool {
    global $pdo;
    $students = $pdo->query("SELECT id FROM users WHERE role = 'student'")->fetchAll(PDO::FETCH_COLUMN);
    if (empty($students)) return false;

    $placeholders = implode(',', array_fill(0, count($students), '(?,?,?,?,?)'));
    $values = [];
    foreach ($students as $sid) {
        array_push($values, $sid, $actor, $message, $type, $ref_id ?: null);
    }

    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, actor, message, type, ref_id)
        VALUES $placeholders
    ");
    return $stmt->execute($values);
}

// ------------------------------------------------------------
//  FETCH notifications for the logged-in user
// ------------------------------------------------------------
function notif_fetch(int $user_id, int $limit = 20): array {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT id, actor, message, type, ref_id, is_read, created_at
        FROM   notifications
        WHERE  user_id = :uid
        ORDER  BY created_at DESC
        LIMIT  :lim
    ");
    $stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
    $stmt->bindValue(':lim', $limit,   PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ------------------------------------------------------------
//  COUNT unread notifications for a user
// ------------------------------------------------------------
function notif_unread_count(int $user_id): int {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM notifications
        WHERE user_id = :uid AND is_read = 0
    ");
    $stmt->execute([':uid' => $user_id]);
    return (int) $stmt->fetchColumn();
}

// ------------------------------------------------------------
//  MARK all notifications as read for a user
// ------------------------------------------------------------
function notif_mark_all_read(int $user_id): bool {
    global $pdo;
    $stmt = $pdo->prepare("
        UPDATE notifications SET is_read = 1
        WHERE  user_id = :uid AND is_read = 0
    ");
    return $stmt->execute([':uid' => $user_id]);
}

// ------------------------------------------------------------
//  MARK a single notification as read
// ------------------------------------------------------------
function notif_mark_one_read(int $notif_id, int $user_id): bool {
    global $pdo;
    $stmt = $pdo->prepare("
        UPDATE notifications SET is_read = 1
        WHERE id = :id AND user_id = :uid
    ");
    return $stmt->execute([':id' => $notif_id, ':uid' => $user_id]);
}

// ------------------------------------------------------------
//  DELETE a single notification (owner only)
// ------------------------------------------------------------
function notif_delete(int $notif_id, int $user_id): bool {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = :id AND user_id = :uid");
    return $stmt->execute([':id' => $notif_id, ':uid' => $user_id]);
}

// ------------------------------------------------------------
//  CLEAR all notifications for a user
// ------------------------------------------------------------
function notif_clear_all(int $user_id): bool {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = :uid");
    return $stmt->execute([':uid' => $user_id]);
}

// ------------------------------------------------------------
//  HELPER: human-readable time-ago string
// ------------------------------------------------------------
function notif_time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return "Just now";
    if ($diff < 3600)   return floor($diff / 60) . "m ago";
    if ($diff < 86400)  return floor($diff / 3600) . "h ago";
    if ($diff < 604800) return floor($diff / 86400) . "d ago";
    return date("M j, Y", strtotime($datetime));
}

// ------------------------------------------------------------
//  HELPER: pick an emoji icon based on notification type / keywords
// ------------------------------------------------------------
function notif_icon(string $type, string $message = ''): string {
    $map = [
        'claimed' => '✅',
        'lost'    => '📦',
        'gallery' => '🖼️',
        'user'    => '👤',
        'general' => '🔔',
    ];
    if (isset($map[$type])) return $map[$type];

    $msg = strtolower(strip_tags($message));
    if (str_contains($msg, 'claimed'))                                    return '✅';
    if (str_contains($msg, 'approved'))                                   return '🎉';
    if (str_contains($msg, 'added') || str_contains($msg, 'registered')) return '📦';
    if (str_contains($msg, 'removed'))                                    return '🗑️';
    if (str_contains($msg, 'updated'))                                    return '✏️';
    return '🔔';
}
