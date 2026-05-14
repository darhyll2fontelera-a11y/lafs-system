<?php
// ============================================================
//  HOW TO USE notif_helper.php IN YOUR EXISTING PAGES
//  Copy the relevant snippet into the file mentioned.
// ============================================================

// ──────────────────────────────────────────────────────────────
//  1.  lost_items.php — when admin ADDS a new lost item
// ──────────────────────────────────────────────────────────────

/*
require "notif_helper.php";

// After your INSERT into lost_items succeeds:
$item_name = htmlspecialchars($_POST['item_name']);
notif_broadcast(
    message: "Admin added a new lost item: <strong>{$item_name}</strong>. Check the gallery!",
    type:    'lost',
    ref_id:  (int) $pdo->lastInsertId(),
    actor:   $_SESSION['fullname']
);
*/


// ──────────────────────────────────────────────────────────────
//  2.  claimed_items.php — when admin marks an item as CLAIMED
// ──────────────────────────────────────────────────────────────

/*
require "notif_helper.php";

// After your UPDATE succeeds:
$item_name  = "Black Umbrella"; // fetch from DB
$student_id = 42;               // the student who claimed it (fetch from DB)

// Notify the specific student whose item was claimed
notif_create(
    user_id: $student_id,
    message: "Your claim for <strong>{$item_name}</strong> has been approved by Admin.",
    type:    'claimed',
    ref_id:  (int) $item_id,
    actor:   $_SESSION['fullname']
);

// Also broadcast to everyone so all students see the gallery is updated
notif_broadcast(
    message: "Item <strong>{$item_name}</strong> has been marked as <strong>Claimed</strong>.",
    type:    'claimed',
    ref_id:  (int) $item_id,
    actor:   $_SESSION['fullname']
);
*/


// ──────────────────────────────────────────────────────────────
//  3.  manage_users.php — when admin REGISTERS or REMOVES a user
// ──────────────────────────────────────────────────────────────

/*
require "notif_helper.php";

// On new student registration approved by admin:
$new_name = htmlspecialchars($_POST['fullname']);
notif_broadcast(
    message: "Admin registered a new student account: <strong>{$new_name}</strong>.",
    type:    'user',
    ref_id:  (int) $pdo->lastInsertId(),
    actor:   $_SESSION['fullname']
);
*/


// ──────────────────────────────────────────────────────────────
//  4.  lost_gallery.php — when admin REMOVES or UPDATES a gallery item
// ──────────────────────────────────────────────────────────────

/*
require "notif_helper.php";

$item_name = "Red Backpack";
notif_broadcast(
    message: "Admin removed <strong>{$item_name}</strong> from the gallery.",
    type:    'gallery',
    ref_id:  (int) $item_id,
    actor:   $_SESSION['fullname']
);
*/


// ──────────────────────────────────────────────────────────────
//  5.  dashboard.php — replace the sample $notifications array
//      with a real DB fetch using notif_helper.php
// ──────────────────────────────────────────────────────────────

/*
require "notif_helper.php";

$uid           = (int) $_SESSION['user_id'];
$notifications = notif_fetch($uid, 20);      // latest 20 for dropdown
$unread_count  = notif_unread_count($uid);
*/
