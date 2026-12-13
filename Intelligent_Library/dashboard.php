<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$program = $_SESSION['program'];
$interests = array_filter(array_map('trim', explode(',', $_SESSION['interests'] ?? '')));

// Kiwango cha faini kwa kila siku iliyochelewa (TZS)
$finePerDay = 500;

/**
 * Hurudisha path salama ya cover image, au fallback SVG data URI endapo picha haipo kwenye uploads/
 */
function resolveCoverPath(string $coverFile): string {
    $safeName = basename($coverFile);
    if ($safeName !== '' && $safeName !== '.' && $safeName !== '..') {
        $diskPath = __DIR__ . '/uploads/' . $safeName;
        if (is_file($diskPath) && filesize($diskPath) > 0) {
            return 'uploads/' . rawurlencode($safeName);
        }
    }

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">'
         . '<rect width="600" height="800" fill="#1e293b"/>'
         . '<rect x="30" y="30" width="540" height="740" rx="18" fill="none" stroke="#38bdf8" stroke-width="3" stroke-dasharray="10 8"/>'
         . '<text x="300" y="370" fill="#38bdf8" font-family="Arial, sans-serif" font-size="32" font-weight="bold" text-anchor="middle">NO COVER IMAGE</text>'
         . '<text x="300" y="420" fill="#94a3b8" font-family="Arial, sans-serif" font-size="20" text-anchor="middle">SmartLib Digital Shelf</text>'
         . '</svg>';

    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

// 1. CHECK OVERDUE & GENERATE SMART NOTIFICATIONS WITH FINE CALCULATION
$checkOverdue = $pdo->prepare("
    SELECT b.id, bk.title, b.due_date
    FROM borrowings b
    JOIN books bk ON b.book_id = bk.id
    WHERE b.user_id = ? AND b.status IN ('borrowed', 'overdue')
");
$checkOverdue->execute([$user_id]);
$activeBorrows = $checkOverdue->fetchAll(PDO::FETCH_ASSOC);

$now = new DateTime();

foreach ($activeBorrows as $borrow) {
    $due = new DateTime($borrow['due_date']);

    if ($now > $due) {
        $overdueDays = max(1, (int)$due->diff($now)->days);
        $estimatedFine = $overdueDays * $finePerDay;

        $pdo->prepare("UPDATE borrowings SET status = 'overdue' WHERE id = ?")->execute([(int)$borrow['id']]);

        $msg = "🚨 DENI: '{$borrow['title']}' imechelewa siku {$overdueDays}. Faini ya sasa: TZS " . number_format($estimatedFine) . ".";
        $pdo->prepare("
            INSERT INTO notifications (user_id, message)
            SELECT ?, ?
            WHERE NOT EXISTS (
                SELECT 1 FROM notifications WHERE user_id = ? AND message = ?
            )
        ")->execute([$user_id, $msg, $user_id, $msg]);
    } else {
        $daysLeft = (int)$now->diff($due)->days;
        if ($daysLeft <= 2) {
            $msg = "⏳ KUMBUSHO: Zimebaki siku {$daysLeft} kurudisha '{$borrow['title']}'.";
            $pdo->prepare("
                INSERT INTO notifications (user_id, message)
                SELECT ?, ?
                WHERE NOT EXISTS (
                    SELECT 1 FROM notifications WHERE user_id = ? AND message = ?
                )
            ")->execute([$user_id, $msg, $user_id, $msg]);
        }
    }
}

// 2. INTELLIGENT RECOMMENDATION QUERY
if (!empty($interests)) {
    $interestOrderCase = [];
    $interestParams = [];
    foreach ($interests as $interest) {
        $interestOrderCase[] = "WHEN category_tag = ? THEN 1";
        $interestParams[] = $interest;
    }
    $caseSql = "CASE " . implode(' ', $interestOrderCase) . " ELSE 2 END";

    $sql = "
        SELECT *
        FROM books
        WHERE target_program = ?
        ORDER BY $caseSql ASC, title ASC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge([$program], $interestParams));
} else {
    $sql = "SELECT * FROM books WHERE target_program = ? ORDER BY title ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$program]);
}
$recommendedBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. VITABU ALIVYOAZIMA SASA HIVI + HESABU YA FAINI
$myBooksStmt = $pdo->prepare("
    SELECT b.id AS borrow_id, bk.title, bk.cover_image, b.due_date, b.status
    FROM borrowings b
    JOIN books bk ON b.book_id = bk.id
    WHERE b.user_id = ? AND b.status IN ('borrowed', 'overdue')
    ORDER BY b.due_date ASC
");
$myBooksStmt->execute([$user_id]);
$rawBorrowedBooks = $myBooksStmt->fetchAll(PDO::FETCH_ASSOC);

$myBorrowedBooks = [];
foreach ($rawBorrowedBooks as $mb) {
    $dueDateObj = new DateTime($mb['due_date']);
    $isOverdue = ($now > $dueDateObj) || ($mb['status'] === 'overdue');
    $overdueDays = $isOverdue ? max(1, (int)$dueDateObj->diff($now)->days) : 0;
    $fineAmount = $overdueDays * $finePerDay;

    $mb['is_overdue'] = $isOverdue;
    $mb['overdue_days'] = $overdueDays;
    $mb['fine_amount'] = $fineAmount;
    $mb['safe_cover'] = resolveCoverPath($mb['cover_image']);
    $myBorrowedBooks[] = $mb;
}

// 4. BORROWING HISTORY (VITABU VILIVYORUDISHWA + FAINI ZAKE)
$historyStmt = $pdo->prepare("
    SELECT b.id, bk.title, bk.author, bk.category_tag, b.borrow_date, b.due_date, b.return_date
    FROM borrowings b
    JOIN books bk ON b.book_id = bk.id
    WHERE b.user_id = ? AND b.status = 'returned'
    ORDER BY b.return_date DESC, b.id DESC
    LIMIT 20
");
$historyStmt->execute([$user_id]);
$rawHistory = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

$borrowingHistory = [];
foreach ($rawHistory as $row) {
    $dueObj = new DateTime($row['due_date']);
    $retObj = !empty($row['return_date']) ? new DateTime($row['return_date']) : clone $dueObj;

    $wasLate = $retObj > $dueObj;
    $lateDays = $wasLate ? max(1, (int)$dueObj->diff($retObj)->days) : 0;
    $finePaid = $lateDays * $finePerDay;

    $row['was_late'] = $wasLate;
    $row['late_days'] = $lateDays;
    $row['fine_amount'] = $finePaid;
    $borrowingHistory[] = $row;
}

// 5. NOTIFICATIONS ZAKE + UNREAD COUNT
$notifStmt = $pdo->prepare("SELECT id, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY is_read ASC, created_at DESC LIMIT 8");
$notifStmt->execute([$user_id]);
$notifications = $notifStmt->fetchAll(PDO::FETCH_ASSOC);

$unreadCountStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$unreadCountStmt->execute([$user_id]);
$unreadCount = (int)$unreadCountStmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartLib Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .search-bar-box {
            margin-bottom: 1.5rem;
        }
        .search-input {
            width: 100%;
            max-width: 480px;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            border: 1px solid var(--glass-border);
            background: rgba(15, 23, 42, 0.85);
            color: var(--text-main);
            font-size: 0.95rem;
        }
        .search-input:focus {
            outline: none;
            border-color: var(--accent);
        }
        .fine-text {
            color: #fca5a5;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
        }
        .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        .mark-all-btn {
            background: transparent;
            border: 1px solid var(--glass-border);
            color: var(--accent);
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 6px;
            cursor: pointer;
        }
        .mark-all-btn:hover {
            border-color: var(--accent);
        }
        .notif-item.unread {
            background: rgba(56, 189, 248, 0.08);
            border-left: 3px solid var(--accent);
            border-radius: 6px;
        }
        .notif-item.read {
            opacity: 0.65;
        }
        .notif-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 0.4rem;
        }
        .mark-read-btn {
            background: rgba(56, 189, 248, 0.16);
            color: var(--accent);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 5px;
            padding: 2px 7px;
            font-size: 0.72rem;
            cursor: pointer;
        }
        .mark-read-btn.is-read-btn {
            background: transparent;
            border-color: transparent;
            color: var(--text-muted);
            cursor: default;
        }

        /* Borrowing History Table */
        .history-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            overflow-x: auto;
            margin-bottom: 3rem;
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
            font-size: 0.9rem;
        }
        .history-table th,
        .history-table td {
            padding: 0.9rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--glass-border);
        }
        .history-table th {
            color: var(--accent);
            font-weight: 700;
            background: rgba(15, 23, 42, 0.55);
        }
        .history-table tr:last-child td {
            border-bottom: none;
        }
        .fine-badge-late {
            display: inline-block;
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.4);
            padding: 3px 9px;
            border-radius: 14px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .fine-badge-clean {
            display: inline-block;
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 3px 9px;
            border-radius: 14px;
            font-size: 0.78rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">🧠 SmartLib AI</div>
    <div class="nav-right">
        <span>Mambo, <strong><?= htmlspecialchars($full_name) ?></strong> (<?= htmlspecialchars($program) ?>)</span>
        <a href="admin_upload.php" style="color: var(--accent); text-decoration: none; font-size: 0.9rem;">+ Add Book</a>

        <div class="notif-wrapper">
            <div class="bell-icon" id="notifBell">
                🔔
                <span class="badge-count" id="unreadBadgeCount" style="display: <?= $unreadCount > 0 ? 'inline-block' : 'none' ?>;"><?= $unreadCount ?></span>
            </div>
            <div class="notif-dropdown" id="notifDropdown">
                <div class="notif-header">
                    <h4 style="color: var(--accent); margin: 0;">Taarifa & Madeni</h4>
                    <?php if (!empty($notifications)): ?>
                        <button type="button" class="mark-all-btn" id="markAllReadBtn">Mark all read</button>
                    <?php endif; ?>
                </div>
                <?php if (empty($notifications)): ?>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Huna deni wala kikumbusho chochote! 🎉</p>
                <?php else: ?>
                    <?php foreach ($notifications as $n): ?>
                        <?php $isRead = (int)$n['is_read'] === 1; ?>
                        <div class="notif-item <?= $isRead ? 'read' : 'unread' ?>" data-notif-id="<?= (int)$n['id'] ?>">
                            <div><?= htmlspecialchars($n['message']) ?></div>
                            <div class="notif-footer">
                                <button
                                    type="button"
                                    class="mark-read-btn <?= $isRead ? 'is-read-btn' : '' ?>"
                                    <?= $isRead ? 'disabled' : '' ?>
                                >
                                    <?= $isRead ? '✓ Read' : 'Mark read' ?>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <a href="logout.php" style="color: var(--danger); text-decoration: none; font-weight: bold;">Logout</a>
    </div>
</nav>

<div class="container">

    <!-- SEHEMU YA 1: VITABU ULIVYOAZIMA + FAINI -->
    <?php if (!empty($myBorrowedBooks)): ?>
        <h2 class="section-title">📖 Vitabu Ulivyoazima (Rudisha kwa Wakati)</h2>
        <div class="book-grid">
            <?php foreach ($myBorrowedBooks as $mb): ?>
                <div class="book-card" style="border-color: <?= $mb['is_overdue'] ? 'var(--danger)' : 'var(--success)' ?>;">
                    <img src="<?= htmlspecialchars($mb['safe_cover']) ?>" alt="<?= htmlspecialchars($mb['title']) ?>" class="book-cover">
                    <div class="book-info">
                        <div>
                            <span class="tag-badge" style="color: <?= $mb['is_overdue'] ? 'var(--danger)' : 'var(--success)' ?>;">
                                Due: <?= date('d M Y', strtotime($mb['due_date'])) ?>
                            </span>
                            <h3 class="book-title"><?= htmlspecialchars($mb['title']) ?></h3>
                            <?php if ($mb['is_overdue']): ?>
                                <p class="fine-text">
                                    ⚠️ Umechelewa siku <?= $mb['overdue_days'] ?> • Faini: TZS <?= number_format($mb['fine_amount']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <form action="borrow_action.php" method="POST">
                            <input type="hidden" name="action" value="return">
                            <input type="hidden" name="borrow_id" value="<?= (int)$mb['borrow_id'] ?>">
                            <button type="submit" class="btn btn-return">Rudisha Kitabu ✅</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- SEHEMU YA 2: RECOMMENDED FOR YOU + LIVE SEARCH -->
    <h2 class="section-title">🎯 Recommended For You (<?= htmlspecialchars($program) ?>)</h2>

    <div class="search-bar-box">
        <input
            type="text"
            id="bookSearchInput"
            class="search-input"
            placeholder="🔍 Tafuta kitabu kwa jina, mwandishi, au course (mfano: Networking, Programming)..."
        >
    </div>

    <div class="book-grid" id="recommendedGrid">
        <?php foreach ($recommendedBooks as $book): ?>
            <?php $safeCover = resolveCoverPath($book['cover_image']); ?>
            <div
                class="book-card"
                data-searchable="true"
                data-title="<?= htmlspecialchars($book['title'], ENT_QUOTES) ?>"
                data-author="<?= htmlspecialchars($book['author'], ENT_QUOTES) ?>"
                data-tag="<?= htmlspecialchars($book['category_tag'], ENT_QUOTES) ?>"
            >
                <img src="<?= htmlspecialchars($safeCover) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="book-cover">
                <div class="book-info">
                    <div>
                        <span class="tag-badge"><?= htmlspecialchars($book['category_tag']) ?></span>
                        <h3 class="book-title"><?= htmlspecialchars($book['title']) ?></h3>
                        <p class="book-author">By <?= htmlspecialchars($book['author']) ?> • Nakala: <?= (int)$book['available_copies'] ?></p>
                    </div>

                    <?php if ((int)$book['available_copies'] > 0): ?>
                        <form action="borrow_action.php" method="POST">
                            <input type="hidden" name="action" value="borrow">
                            <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
                            <button type="submit" class="btn btn-primary">Borrow Book 📚</button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-disabled" disabled>Out of Stock 🚫</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <p id="noSearchResults" style="display: none; color: var(--text-muted); margin-top: -1.5rem; margin-bottom: 2rem;">
        Hakuna kitabu kilichopatikana kinachofanana na utafutaji wako. 😅
    </p>

    <!-- SEHEMU YA 3: BORROWING HISTORY (VITABU VILIVYORUDISHWA & FAINI) -->
    <h2 class="section-title">🕘 Borrowing History (Vitabu Ulivyowahi Kurudisha)</h2>
    <div class="history-card">
        <?php if (empty($borrowingHistory)): ?>
            <p style="padding: 1.25rem; color: var(--text-muted); font-size: 0.9rem;">
                Bado hujarudisha kitabu chochote kwenye mfumo. Ukiazima na kurudisha, historia pamoja na faini zitaonekana hapa.
            </p>
        <?php else: ?>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Kitabu</th>
                        <th>Category</th>
                        <th>Tarehe ya Kuazima</th>
                        <th>Due Date</th>
                        <th>Tarehe ya Kurudisha</th>
                        <th>Faini / Hali</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($borrowingHistory as $hist): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($hist['title']) ?></strong><br>
                                <span style="color: var(--text-muted); font-size: 0.8rem;">By <?= htmlspecialchars($hist['author']) ?></span>
                            </td>
                            <td><span class="tag-badge" style="margin-bottom: 0;"><?= htmlspecialchars($hist['category_tag']) ?></span></td>
                            <td><?= date('d M Y', strtotime($hist['borrow_date'])) ?></td>
                            <td><?= date('d M Y', strtotime($hist['due_date'])) ?></td>
                            <td><?= date('d M Y', strtotime($hist['return_date'])) ?></td>
                            <td>
                                <?php if ($hist['was_late']): ?>
                                    <span class="fine-badge-late">
                                        Late <?= $hist['late_days'] ?>d • TZS <?= number_format($hist['fine_amount']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="fine-badge-clean">On Time • TZS 0</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<script src="assets/js/app.js"></script>
</body>
</html>