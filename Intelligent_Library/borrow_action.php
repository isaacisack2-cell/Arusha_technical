<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$finePerDay = 500;

if ($action === 'borrow') {
    $book_id = (int)($_POST['book_id'] ?? 0);

    if ($book_id > 0) {
        try {
            $pdo->beginTransaction();

            $dupStmt = $pdo->prepare("
                SELECT id FROM borrowings
                WHERE user_id = ? AND book_id = ? AND status IN ('borrowed', 'overdue')
                LIMIT 1
            ");
            $dupStmt->execute([$user_id, $book_id]);

            if ($dupStmt->fetch()) {
                $pdo->rollBack();
                header("Location: dashboard.php");
                exit;
            }

            $stmt = $pdo->prepare("SELECT title, available_copies FROM books WHERE id = ? FOR UPDATE");
            $stmt->execute([$book_id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($book && (int)$book['available_copies'] > 0) {
                $updateBook = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0");
                $updateBook->execute([$book_id]);

                if ($updateBook->rowCount() > 0) {
                    $due_date = date('Y-m-d H:i:s', strtotime('+7 days'));
                    $insertBorrow = $pdo->prepare("INSERT INTO borrowings (user_id, book_id, due_date) VALUES (?, ?, ?)");
                    $insertBorrow->execute([$user_id, $book_id, $due_date]);

                    $msg = "📚 Umeazima '{$book['title']}'. Rudisha kabla ya " . date('d M Y', strtotime($due_date));
                    $insertNotif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                    $insertNotif->execute([$user_id, $msg]);
                }
            }

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }
} elseif ($action === 'return') {
    $borrow_id = (int)($_POST['borrow_id'] ?? 0);

    if ($borrow_id > 0) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                SELECT b.book_id, b.due_date, bk.title
                FROM borrowings b
                JOIN books bk ON b.book_id = bk.id
                WHERE b.id = ? AND b.user_id = ? AND b.status IN ('borrowed', 'overdue')
                FOR UPDATE
            ");
            $stmt->execute([$borrow_id, $user_id]);
            $borrow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($borrow) {
                $now = new DateTime();
                $due = new DateTime($borrow['due_date']);
                $fineSummary = '';

                if ($now > $due) {
                    $lateDays = max(1, (int)$due->diff($now)->days);
                    $totalFine = $lateDays * $finePerDay;
                    $fineSummary = " (Umechelewa siku {$lateDays} — Faini: TZS " . number_format($totalFine) . ")";
                }

                $updBorrow = $pdo->prepare("UPDATE borrowings SET status = 'returned', return_date = NOW() WHERE id = ?");
                $updBorrow->execute([$borrow_id]);

                $updBook = $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
                $updBook->execute([(int)$borrow['book_id']]);

                $msg = "✅ Umerudisha '{$borrow['title']}'{$fineSummary}.";
                $insNotif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                $insNotif->execute([$user_id, $msg]);
            }

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }
}

header("Location: dashboard.php");
exit;