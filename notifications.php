<?php
require "auth_check.php";
require "notif_helper.php";

// Support both session key conventions
$uid           = (int) ($_SESSION['user_id'] ?? $_SESSION['student_number'] ?? 0);
$filter        = $_GET['filter'] ?? 'all';
$notifications = notif_fetch($uid, 100);
$unread_count  = notif_unread_count($uid);

$filtered = array_filter($notifications, function($n) use ($filter) {
    if ($filter === 'all')    return true;
    if ($filter === 'unread') return $n['is_read'] == 0;
    return $n['type'] === $filter;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications — PUP LAFS</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
            --unread-bg:   #fff5f5;
            --shadow:      0 2px 12px rgba(0,0,0,0.08);
        }
        body.dark {
            --bg:        #121212;
            --card-bg:   #1e1e1e;
            --text:      #f0f0f0;
            --sub:       #aaa;
            --border:    #333;
            --unread-bg: #2a1a1a;
            --shadow:    0 2px 12px rgba(0,0,0,0.35);
        }

        body {
            font-family: 'Libre Franklin', sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
            min-height: 100vh;
        }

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
        .logo { width: 36px; height: 36px; object-fit: contain; }
        .logo-section h2 { font-size: 0.95rem; font-weight: 600; letter-spacing: 0.05em; }
        .header-right { display: flex; align-items: center; gap: 8px; }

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
        .nav-btn:hover { background: var(--red-hover); }

        .toggle-btn {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: none;
            padding: 6px 10px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1rem;
            transition: background 0.2s;
        }
        .toggle-btn:hover { background: rgba(255,255,255,0.28); }

        .page {
            max-width: 760px;
            margin: 36px auto 60px;
            padding: 0 20px;
        }

        .page-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .page-title h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .page-title h1 .badge {
            background: var(--red-hover);
            color: #fff;
            font-size: 0.72rem;
            padding: 2px 9px;
            border-radius: 12px;
        }

        .action-btns { display: flex; gap: 8px; }
        .btn-sm {
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 0.77rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            font-family: 'Libre Franklin', sans-serif;
            transition: background 0.2s;
            letter-spacing: 0.03em;
        }
        .btn-mark-all { background: var(--maroon); color: #fff; }
        .btn-mark-all:hover { background: var(--maroon-dark); }
        .btn-clear { background: #e0e0e0; color: #333; }
        .btn-clear:hover { background: #ccc; }
        body.dark .btn-clear { background: #333; color: #eee; }
        body.dark .btn-clear:hover { background: #444; }

        .filter-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--border);
            padding-bottom: 10px;
        }
        .tab {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.77rem;
            font-weight: 500;
            color: var(--sub);
            background: transparent;
            border: 1px solid var(--border);
            transition: all 0.18s;
            white-space: nowrap;
        }
        .tab:hover { background: var(--unread-bg); color: var(--maroon); border-color: var(--maroon); }
        .tab.active { background: var(--maroon); color: #fff; border-color: var(--maroon); }

        .notif-list { display: flex; flex-direction: column; gap: 8px; }

        .notif-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: var(--shadow);
            transition: background 0.15s, transform 0.15s;
            position: relative;
            cursor: pointer;
        }
        .notif-card.unread {
            background: var(--unread-bg);
            border-left: 3px solid var(--maroon);
        }
        .notif-card:hover { transform: translateX(3px); }

        .notif-icon { font-size: 1.5rem; flex-shrink: 0; margin-top: 2px; }
        .notif-body { flex: 1; min-width: 0; }
        .notif-msg  { font-size: 0.86rem; color: var(--text); line-height: 1.5; margin-bottom: 6px; }

        .notif-meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .notif-time  { font-size: 0.72rem; color: var(--sub); }
        .notif-actor {
            font-size: 0.72rem;
            color: var(--maroon);
            font-weight: 600;
            background: rgba(128,0,0,0.08);
            padding: 2px 8px;
            border-radius: 10px;
        }
        body.dark .notif-actor { background: rgba(200,50,50,0.15); color: #ff9999; }

        .type-chip {
            font-size: 0.68rem;
            background: var(--border);
            color: var(--sub);
            padding: 2px 8px;
            border-radius: 10px;
            text-transform: capitalize;
        }

        .unread-dot {
            width: 9px; height: 9px;
            background: var(--red-hover);
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 6px;
        }

        .del-btn {
            position: absolute;
            top: 10px;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            color: var(--sub);
            opacity: 0;
            transition: opacity 0.15s, color 0.15s;
            padding: 2px 5px;
            border-radius: 4px;
        }
        .notif-card:hover .del-btn { opacity: 1; }
        .del-btn:hover { color: #cc0000; background: #ffeaea; }

        .empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--sub);
        }
        .empty-icon { font-size: 3rem; margin-bottom: 12px; }
        .empty p { font-size: 0.9rem; }

        /* Live indicator */
        .live-dot {
            display: inline-block;
            width: 8px; height: 8px;
            background: #22c55e;
            border-radius: 50%;
            margin-left: 8px;
            animation: pulse 2s infinite;
            vertical-align: middle;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }

        #toast {
            position: fixed;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%) translateY(60px);
            background: #1a1a1a;
            color: #fff;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 0.83rem;
            font-weight: 500;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            transition: transform 0.3s ease;
            z-index: 9999;
            white-space: nowrap;
        }
        #toast.show { transform: translateX(-50%) translateY(0); }
    </style>
</head>
<body>

<!-- ── HEADER ──────────────────────────────────────────────── -->
<div class="header">
    <div class="logo-section">
        <img src="images/logo.png" class="logo" alt="PUP Logo">
        <h2>PUP — LAFS</h2>
    </div>
    <div class="header-right">
        <a href="dashboard.php" class="nav-btn">← Dashboard</a>
        <button id="darkToggle" class="toggle-btn" title="Toggle dark mode">🌙</button>
    </div>
</div>

<!-- ── MAIN PAGE ────────────────────────────────────────────── -->
<div class="page">

    <div class="page-title">
        <h1>
            🔔 Notifications
            <span class="badge" id="unreadBadge" <?php echo $unread_count === 0 ? 'style="display:none"' : ''; ?>>
                <?php echo $unread_count; ?> unread
            </span>
            <span class="live-dot" title="Live updates active"></span>
        </h1>
        <div class="action-btns">
            <button class="btn-sm btn-mark-all" id="markAllBtn"
                    <?php echo $unread_count === 0 ? 'style="display:none"' : ''; ?>
                    onclick="markAllRead()">✓ Mark all read</button>
            <button class="btn-sm btn-clear" id="clearBtn"
                    <?php echo empty($notifications) ? 'style="display:none"' : ''; ?>
                    onclick="clearAll()">🗑 Clear all</button>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <?php
        $tabs = [
            'all'     => '🔔 All',
            'unread'  => '🔴 Unread',
            'claimed' => '✅ Claimed',
            'lost'    => '📦 Lost Items',
            'gallery' => '🖼️ Gallery',
            'user'    => '👤 Users',
        ];
        foreach ($tabs as $key => $label):
        ?>
            <a href="?filter=<?php echo $key; ?>"
               class="tab <?php echo $filter === $key ? 'active' : ''; ?>">
                <?php echo $label; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Notifications -->
    <div class="notif-list" id="notifList">
        <?php if (empty($filtered)): ?>
            <div class="empty" id="emptyState">
                <div class="empty-icon">📭</div>
                <p>No notifications here yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($filtered as $n): ?>
            <div class="notif-card <?php echo !$n['is_read'] ? 'unread' : ''; ?>"
                 id="nc-<?php echo $n['id']; ?>"
                 onclick="markOneRead(<?php echo $n['id']; ?>, this)">

                <div class="notif-icon">
                    <?php echo notif_icon($n['type'], $n['message']); ?>
                </div>

                <div class="notif-body">
                    <div class="notif-msg"><?php echo $n['message']; ?></div>
                    <div class="notif-meta">
                        <span class="notif-actor">👤 <?php echo htmlspecialchars($n['actor']); ?></span>
                        <span class="notif-time">
                            🕐 <?php echo notif_time_ago($n['created_at']); ?>
                            &nbsp;·&nbsp;
                            <?php echo date("M j, Y g:i A", strtotime($n['created_at'])); ?>
                        </span>
                        <span class="type-chip"><?php echo htmlspecialchars($n['type']); ?></span>
                    </div>
                </div>

                <?php if (!$n['is_read']): ?>
                    <div class="unread-dot" id="dot-<?php echo $n['id']; ?>"></div>
                <?php endif; ?>

                <button class="del-btn" title="Delete"
                        onclick="event.stopPropagation(); deleteOne(<?php echo $n['id']; ?>, this)">✕</button>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<div id="toast"></div>

<!-- ── SCRIPTS ──────────────────────────────────────────────── -->
<script>
/* Dark mode */
const toggle = document.getElementById("darkToggle");
if (localStorage.getItem("darkMode") === "enabled") {
    document.body.classList.add("dark");
    toggle.textContent = "☀️";
}
toggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    const dark = document.body.classList.contains("dark");
    localStorage.setItem("darkMode", dark ? "enabled" : "disabled");
    toggle.textContent = dark ? "☀️" : "🌙";
});

/* Toast */
function showToast(msg) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 2800);
}

/* POST helper */
async function notifPost(body) {
    const res = await fetch("mark_notifications_read.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(body)
    });
    return res.json();
}

/* Mark all read */
async function markAllRead() {
    const data = await notifPost({ action: "all" });
    if (data.success) {
        document.querySelectorAll(".notif-card.unread").forEach(el => el.classList.remove("unread"));
        document.querySelectorAll(".unread-dot").forEach(el => el.remove());
        document.getElementById("markAllBtn").style.display = "none";
        document.getElementById("unreadBadge").style.display = "none";
        showToast("✅ All notifications marked as read");
    }
}

/* Mark one read */
async function markOneRead(id, cardEl) {
    if (!cardEl.classList.contains("unread")) return;
    const data = await notifPost({ action: "one", id });
    if (data.success) {
        cardEl.classList.remove("unread");
        document.getElementById("dot-" + id)?.remove();
    }
}

/* Delete one */
async function deleteOne(id, btn) {
    const card = document.getElementById("nc-" + id);
    const data = await notifPost({ action: "delete", id });
    if (data.success) {
        card.style.transition = "opacity 0.3s, transform 0.3s";
        card.style.opacity = "0";
        card.style.transform = "translateX(20px)";
        setTimeout(() => { card.remove(); checkEmpty(); }, 320);
        showToast("🗑 Notification deleted");
    }
}

/* Clear all */
async function clearAll() {
    if (!confirm("Delete all notifications? This cannot be undone.")) return;
    const data = await notifPost({ action: "clear" });
    if (data.success) {
        document.getElementById("notifList").innerHTML =
            `<div class="empty" id="emptyState"><div class="empty-icon">📭</div><p>No notifications here yet.</p></div>`;
        document.getElementById("clearBtn").style.display = "none";
        document.getElementById("markAllBtn").style.display = "none";
        document.getElementById("unreadBadge").style.display = "none";
        showToast("🗑 All notifications cleared");
    }
}

function checkEmpty() {
    const list = document.getElementById("notifList");
    if (!list.querySelector(".notif-card")) {
        list.innerHTML = `<div class="empty" id="emptyState"><div class="empty-icon">📭</div><p>No notifications here yet.</p></div>`;
    }
}

/* ── Real-time polling every 15 seconds ─────────────────── */
const currentFilter = "<?php echo $filter; ?>";
let knownIds = new Set([<?php echo implode(',', array_column(iterator_to_array($filtered), 'id') ?: []); ?>]);

function buildCard(n) {
    return `
    <div class="notif-card unread" id="nc-${n.id}" onclick="markOneRead(${n.id}, this)">
        <div class="notif-icon">${n.icon}</div>
        <div class="notif-body">
            <div class="notif-msg">${n.message}</div>
            <div class="notif-meta">
                <span class="notif-actor">👤 ${n.actor ?? 'Admin'}</span>
                <span class="notif-time">🕐 ${n.time_ago} &nbsp;·&nbsp; ${n.date_fmt}</span>
                <span class="type-chip">${n.type}</span>
            </div>
        </div>
        <div class="unread-dot" id="dot-${n.id}"></div>
        <button class="del-btn" title="Delete"
                onclick="event.stopPropagation(); deleteOne(${n.id}, this)">✕</button>
    </div>`;
}

async function pollNotifications() {
    try {
        const res  = await fetch("get_notifications.php?limit=100");
        const data = await res.json();
        if (!data.success) return;

        const list = document.getElementById("notifList");
        const emptyState = document.getElementById("emptyState");

        let addedAny = false;
        data.notifications.forEach(n => {
            // Apply client-side filter
            const matchesFilter =
                currentFilter === 'all'    ||
                (currentFilter === 'unread' && n.is_read == 0) ||
                currentFilter === n.type;

            if (!knownIds.has(n.id) && matchesFilter) {
                knownIds.add(n.id);
                if (emptyState) emptyState.remove();
                list.insertAdjacentHTML("afterbegin", buildCard(n));
                showToast("🔔 New: " + n.message.replace(/<[^>]+>/g, ''));
                addedAny = true;
            }
        });

        // Update unread badge
        const badge = document.getElementById("unreadBadge");
        const markBtn = document.getElementById("markAllBtn");
        if (data.unread_count > 0) {
            badge.textContent = data.unread_count + " unread";
            badge.style.display = "";
            markBtn.style.display = "";
        } else {
            badge.style.display = "none";
            markBtn.style.display = "none";
        }

    } catch(e) {
        console.warn("Poll error:", e);
    }
}

setInterval(pollNotifications, 15000);
</script>

</body>
</html>
