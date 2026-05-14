<?php
require "auth_check.php"; // handles session_start + login check
require_once "db.php";
require_once "notif_helper.php";

// ── Load real notifications from DB ──────────────────────────────────────────
$uid          = (int) ($_SESSION['user_id'] ?? $_SESSION['student_number'] ?? 0);
$notifications = notif_fetch($uid, 20);
$unread_count  = notif_unread_count($uid);
// ─────────────────────────────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PUP LAFS</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ── RESET & BASE ──────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --maroon:      #800000;
            --maroon-dark: #5c0000;
            --red-hover:   #cc0000;
            --gold:        #FFD700;
            --bg:          #f4f4f4;
            --card-bg:     #ffffff;
            --text:        #1a1a1a;
            --sub:         #666;
            --border:      #e0e0e0;
            --notif-unread:#fff8f8;
            --notif-dot:   #e53935;
            --shadow:      0 4px 16px rgba(0,0,0,0.10);
        }

        body {
            font-family: 'Libre Franklin', sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
            min-height: 100vh;
        }

        /* ── DARK MODE ─────────────────────────────────── */
        body.dark {
            --bg:          #121212;
            --card-bg:     #1e1e1e;
            --text:        #f0f0f0;
            --sub:         #aaa;
            --border:      #333;
            --notif-unread:#2a1a1a;
            --shadow:      0 4px 16px rgba(0,0,0,0.40);
        }

        /* ── HEADER ────────────────────────────────────── */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--maroon);
            padding: 10px 24px;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 12px rgba(0,0,0,0.25);
        }
        body.dark .header { background: #1f1f1f; }

        .logo-section { display: flex; align-items: center; gap: 10px; }
        .logo { width: 38px; height: 38px; object-fit: contain; }
        .logo-section h2 { font-size: 1rem; font-weight: 600; letter-spacing: 0.05em; }

        .nav { display: flex; align-items: center; gap: 4px; }

        .nav-btn {
            text-decoration: none;
            color: #fff;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            transition: background 0.2s;
        }
        .nav-btn:hover, .nav-btn.active { background: var(--red-hover); }
        body.dark .nav-btn:hover, body.dark .nav-btn.active { background: #333; }

        .role-badge {
            background: #fff;
            color: var(--maroon);
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            margin: 0 6px;
            white-space: nowrap;
        }
        .role-badge.admin-badge { background: var(--gold); color: #333; }

        .toggle-btn {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: none;
            padding: 6px 10px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1rem;
            margin-left: 4px;
            transition: background 0.2s;
        }
        .toggle-btn:hover { background: rgba(255,255,255,0.28); }

        /* ── NOTIFICATION BELL ─────────────────────────── */
        .notif-wrapper {
            position: relative;
            margin: 0 4px;
        }

        .notif-bell {
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, transform 0.15s;
            position: relative;
        }
        .notif-bell:hover { background: rgba(255,255,255,0.28); transform: scale(1.08); }
        .notif-bell.has-unread { animation: bellRing 1.8s ease infinite; }

        @keyframes bellRing {
            0%,100% { transform: rotate(0deg); }
            10%      { transform: rotate(12deg); }
            20%      { transform: rotate(-10deg); }
            30%      { transform: rotate(8deg); }
            40%      { transform: rotate(-6deg); }
            50%      { transform: rotate(0deg); }
        }

        .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ff3b3b;
            color: #fff;
            font-size: 0.62rem;
            font-weight: 700;
            min-width: 17px;
            height: 17px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid var(--maroon);
            pointer-events: none;
        }

        /* ── NOTIFICATION DROPDOWN ─────────────────────── */
        .notif-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 340px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            overflow: hidden;
            z-index: 200;
            animation: dropIn 0.2s ease;
        }
        .notif-dropdown.open { display: block; }

        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px 10px;
            border-bottom: 1px solid var(--border);
        }
        .notif-header-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .notif-header-title .count {
            background: #ff3b3b;
            color: #fff;
            font-size: 0.65rem;
            padding: 2px 7px;
            border-radius: 10px;
        }
        .mark-all-btn {
            background: none;
            border: none;
            color: var(--maroon);
            font-size: 0.72rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Libre Franklin', sans-serif;
        }
        .mark-all-btn:hover { text-decoration: underline; }

        .notif-list {
            max-height: 340px;
            overflow-y: auto;
        }
        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: background 0.15s;
            position: relative;
        }
        .notif-item:hover { background: var(--notif-unread); }
        .notif-item.unread { background: var(--notif-unread); }
        .notif-item:last-child { border-bottom: none; }

        .notif-icon { font-size: 1.2rem; flex-shrink: 0; margin-top: 2px; }
        .notif-body { flex: 1; min-width: 0; }
        .notif-msg  { font-size: 0.8rem; color: var(--text); line-height: 1.45; margin-bottom: 3px; }
        .notif-time { font-size: 0.68rem; color: var(--sub); }

        .unread-dot {
            width: 8px; height: 8px;
            background: var(--notif-dot);
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 6px;
        }

        .notif-empty {
            padding: 28px 16px;
            text-align: center;
            font-size: 0.82rem;
            color: var(--sub);
        }

        .notif-footer {
            padding: 10px 16px;
            border-top: 1px solid var(--border);
            text-align: center;
        }
        .notif-footer a {
            font-size: 0.77rem;
            color: var(--maroon);
            text-decoration: none;
            font-weight: 600;
        }
        .notif-footer a:hover { text-decoration: underline; }

        /* ── WELCOME BAR ───────────────────────────────── */
        .welcome-bar {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: #fff;
            padding: 14px 28px;
            font-size: 0.88rem;
            letter-spacing: 0.02em;
        }

        /* ── DASHBOARD CARDS ───────────────────────────── */
        .dashboard {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            justify-content: center;
            padding: 40px 24px;
            max-width: 900px;
            margin: 0 auto;
        }

        .card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 30px 24px;
            width: 180px;
            text-align: center;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: transform 0.18s, box-shadow 0.18s;
            border: 1px solid var(--border);
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.14); }
        .card.locked { opacity: 0.55; cursor: default; }
        .card.locked:hover { transform: none; box-shadow: var(--shadow); }

        .card-img { width: 76px; margin-bottom: 12px; }
        .card h3 { font-size: 0.82rem; font-weight: 600; letter-spacing: 0.04em; color: var(--text); }
        .lock-icon { font-size: 0.72rem; color: var(--sub); margin-top: 6px; }

        /* ── NEW NOTIFICATION TOAST ─────────────────────── */
        #notifToast {
            position: fixed;
            bottom: 28px;
            right: 24px;
            background: var(--maroon);
            color: #fff;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 500;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            transform: translateY(80px);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
            z-index: 9999;
            max-width: 300px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        #notifToast.show { transform: translateY(0); opacity: 1; }
    </style>
</head>
<body>

<!-- ── HEADER ──────────────────────────────────────────────── -->
<div class="header">
    <div class="logo-section">
        <img src="images/logo.png" class="logo" alt="PUP Logo">
        <h2>PUP — LAFS</h2>
    </div>

    <div class="nav">
        <?php if (isAdmin()): ?>
            <a href="claimed_items.php" class="nav-btn">CLAIMED ITEMS</a>
            <a href="lost_items.php"    class="nav-btn">ADD LOST ITEMS</a>
            <a href="lost_gallery.php"  class="nav-btn">GALLERY</a>
            <a href="manage_users.php"  class="nav-btn">MANAGE USERS</a>
        <?php else: ?>
            <a href="lost_gallery.php"  class="nav-btn">GALLERY</a>
        <?php endif; ?>

        <span class="role-badge <?php echo isAdmin() ? 'admin-badge' : ''; ?>">
            <?php echo isAdmin() ? ' Admin' : '👤 ' . htmlspecialchars($_SESSION['fullname']); ?>
        </span>

        <!-- ── NOTIFICATION BELL ───────────────────────── -->
        <div class="notif-wrapper" id="notifWrapper">
            <button class="notif-bell <?php echo $unread_count > 0 ? 'has-unread' : ''; ?>"
                    id="notifBtn" aria-label="Notifications" title="Notifications">
                🔔
                <span class="notif-badge" id="notifBadge"
                      style="<?php echo $unread_count === 0 ? 'display:none' : ''; ?>">
                    <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                </span>
            </button>

            <!-- Dropdown -->
            <div class="notif-dropdown" id="notifDropdown">
                <div class="notif-header">
                    <span class="notif-header-title">
                        Notifications
                        <span class="count" id="unreadChip"
                              style="<?php echo $unread_count === 0 ? 'display:none' : ''; ?>">
                            <?php echo $unread_count; ?> new
                        </span>
                    </span>
                    <button class="mark-all-btn" id="markAllBtn"
                            style="<?php echo $unread_count === 0 ? 'display:none' : ''; ?>"
                            onclick="markAllRead()">Mark all read</button>
                </div>

                <div class="notif-list" id="notifList">
                    <?php if (empty($notifications)): ?>
                        <div class="notif-empty" id="emptyMsg">🎉 No notifications yet</div>
                    <?php else: ?>
                        <?php foreach ($notifications as $n): ?>
                        <div class="notif-item <?php echo !$n['is_read'] ? 'unread' : ''; ?>"
                             id="notif-<?php echo $n['id']; ?>"
                             onclick="markOneRead(<?php echo $n['id']; ?>, this)">
                            <div class="notif-icon"><?php echo notif_icon($n['type'], $n['message']); ?></div>
                            <div class="notif-body">
                                <div class="notif-msg"><?php echo $n['message']; ?></div>
                                <div class="notif-time">
                                    🕐 <?php echo notif_time_ago($n['created_at']); ?>
                                    &nbsp;·&nbsp;
                                    <?php echo date("M j, Y g:i A", strtotime($n['created_at'])); ?>
                                </div>
                            </div>
                            <?php if (!$n['is_read']): ?>
                                <div class="unread-dot" id="dot-<?php echo $n['id']; ?>"></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="notif-footer">
                    <a href="notifications.php">View all notifications →</a>
                </div>
            </div>
        </div>
        <!-- END NOTIFICATION BELL -->

        <a href="logout.php" class="nav-btn">LOGOUT</a>
        <button id="darkToggle" class="toggle-btn" title="Toggle dark mode">🌙</button>
    </div>
</div>

<!-- ── WELCOME BAR ──────────────────────────────────────── -->
<div class="welcome-bar">
    Welcome, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>!
    <?php if (isStudent()): ?>
        You are logged in as a <strong>Student</strong> — you can browse the Lost Items Gallery.
    <?php else: ?>
        You are logged in as <strong>Administrator</strong> — you have full access.
    <?php endif; ?>
</div>

<!-- ── DASHBOARD CARDS ──────────────────────────────────── -->
<div class="dashboard">

    <!-- CLAIMED ITEMS -->
    <?php if (isAdmin()): ?>
    <div class="card" onclick="location.href='claimed_items.php'">
        <img src="images/logo1.png" class="card-img" alt="">
        <h3>CLAIMED ITEMS</h3>
    </div>
    <?php else: ?>
    <div class="card locked" title="Admin only">
        <img src="images/logo1.png" class="card-img" alt="">
        <h3>CLAIMED ITEMS</h3>
        <p class="lock-icon"> Admin Only</p>
    </div>
    <?php endif; ?>

    <!-- LOST ITEMS -->
    <?php if (isAdmin()): ?>
    <div class="card" onclick="location.href='lost_items.php'">
        <img src="images/logo2.png" class="card-img" alt="">
        <h3>ADD LOST ITEMS</h3>
    </div>
    <?php else: ?>
    <div class="card locked" title="Admin only">
        <img src="images/logo2.png" class="card-img" alt="">
        <h3>ADD LOST ITEMS</h3>
        <p class="lock-icon">🔒 Admin Only</p>
    </div>
    <?php endif; ?>

    <!-- GALLERY — everyone -->
    <div class="card" onclick="location.href='lost_gallery.php'">
        <img src="images/logo3.png" class="card-img" alt="">
        <h3>GALLERY</h3>
    </div>

    <!-- MANAGE USERS -->
    <?php if (isAdmin()): ?>
    <div class="card" onclick="location.href='manage_users.php'">
        <img src="images/logo4.png" class="card-img" alt="">
        <h3>MANAGE USERS</h3>
    </div>
    <?php else: ?>
    <div class="card locked" title="Admin only">
        <img src="images/logo4.png" class="card-img" alt="">
        <h3>NOTIFICATIONS</h3>
        <p class="lock-icon">🔒 Admin Only</p>
    </div>
    <?php endif; ?>

</div>

<!-- ── NEW NOTIFICATION TOAST ───────────────────────────── -->
<div id="notifToast">🔔 <span id="notifToastMsg"></span></div>

<!-- ── SCRIPTS ──────────────────────────────────────────── -->
<script>
/* ── Dark mode toggle ──────────────────────────────────── */
const toggleBtn = document.getElementById("darkToggle");
if (localStorage.getItem("darkMode") === "enabled") {
    document.body.classList.add("dark");
    toggleBtn.textContent = "☀️";
}
toggleBtn.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    const isDark = document.body.classList.contains("dark");
    localStorage.setItem("darkMode", isDark ? "enabled" : "disabled");
    toggleBtn.textContent = isDark ? "☀️" : "🌙";
});

/* ── Notification dropdown toggle ──────────────────────── */
const notifBtn      = document.getElementById("notifBtn");
const notifDropdown = document.getElementById("notifDropdown");
const notifWrapper  = document.getElementById("notifWrapper");

notifBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    notifDropdown.classList.toggle("open");
});
document.addEventListener("click", (e) => {
    if (!notifWrapper.contains(e.target)) {
        notifDropdown.classList.remove("open");
    }
});

/* ── Toast helper ──────────────────────────────────────── */
function showToast(msg) {
    document.getElementById("notifToastMsg").innerHTML = msg;
    const toast = document.getElementById("notifToast");
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 4000);
}

/* ── Update badge count ─────────────────────────────────── */
function updateBadge(count) {
    const badge     = document.getElementById("notifBadge");
    const chip      = document.getElementById("unreadChip");
    const markBtn   = document.getElementById("markAllBtn");
    const bell      = document.getElementById("notifBtn");

    if (count > 0) {
        badge.textContent = count > 9 ? '9+' : count;
        badge.style.display = '';
        chip.textContent = count + ' new';
        chip.style.display = '';
        markBtn.style.display = '';
        bell.classList.add("has-unread");
    } else {
        badge.style.display = 'none';
        chip.style.display = 'none';
        markBtn.style.display = 'none';
        bell.classList.remove("has-unread");
    }
}

/* ── Build a notification item HTML ─────────────────────── */
function buildNotifItem(n) {
    return `
    <div class="notif-item unread" id="notif-${n.id}" onclick="markOneRead(${n.id}, this)">
        <div class="notif-icon">${n.icon}</div>
        <div class="notif-body">
            <div class="notif-msg">${n.message}</div>
            <div class="notif-time">🕐 ${n.time_ago} &nbsp;·&nbsp; ${n.date_fmt}</div>
        </div>
        <div class="unread-dot" id="dot-${n.id}"></div>
    </div>`;
}

/* ── Real-time polling every 15 seconds ─────────────────── */
let lastUnreadCount = <?php echo $unread_count; ?>;
let knownIds = new Set([<?php echo implode(',', array_column($notifications, 'id')); ?>]);

async function pollNotifications() {
    try {
        const res  = await fetch("get_notifications.php?limit=20");
        const data = await res.json();
        if (!data.success) return;

        const newCount = data.unread_count;
        updateBadge(newCount);

        // Check for brand-new notifications and prepend them
        const list    = document.getElementById("notifList");
        const emptyMsg = document.getElementById("emptyMsg");
        let hasNew = false;

        data.notifications.forEach(n => {
            if (!knownIds.has(n.id)) {
                knownIds.add(n.id);
                hasNew = true;
                if (emptyMsg) emptyMsg.remove();
                list.insertAdjacentHTML("afterbegin", buildNotifItem(n));
                showToast(n.message);
            }
        });

        lastUnreadCount = newCount;
    } catch (e) {
        console.warn("Notification poll failed:", e);
    }
}

// Start polling every 15 seconds
setInterval(pollNotifications, 15000);

/* ── Mark all read ─────────────────────────────────────── */
async function markAllRead() {
    const res  = await fetch("mark_notifications_read.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "all" })
    });
    const data = await res.json();
    if (data.success) {
        document.querySelectorAll(".notif-item.unread").forEach(el => el.classList.remove("unread"));
        document.querySelectorAll(".unread-dot").forEach(el => el.remove());
        updateBadge(0);
    }
}

/* ── Mark one read ─────────────────────────────────────── */
async function markOneRead(id, cardEl) {
    if (!cardEl.classList.contains("unread")) return;
    const res  = await fetch("mark_notifications_read.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "one", id })
    });
    const data = await res.json();
    if (data.success) {
        cardEl.classList.remove("unread");
        document.getElementById("dot-" + id)?.remove();
        updateBadge(Math.max(0, lastUnreadCount - 1));
        lastUnreadCount = Math.max(0, lastUnreadCount - 1);
    }
}
</script>

</body>
</html>
