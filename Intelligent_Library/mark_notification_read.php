<?php
session_start();
require 'config/db.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Tafadhali ingia kwenye mfumo kwanza.'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method hairuhusiwi.'
    ]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Payload ya JSON si sahihi.'
    ]);
    exit;
}

$markAll = !empty($data['mark_all']);
$notificationId = isset($data['notification_id']) ? (int)$data['notification_id'] : 0;

try {
    if ($markAll) {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
    } elseif ($notificationId > 0) {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$notificationId, $user_id]);

        if ($stmt->rowCount() === 0) {
            // Angalia kama tayari ilikuwa is_read = 1 au haipo kwa user huyu
            $checkStmt = $pdo->prepare("SELECT id FROM notifications WHERE id = ? AND user_id = ?");
            $checkStmt->execute([$notificationId, $user_id]);
            if (!$checkStmt->fetch()) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Notification haikupatikana.'
                ]);
                exit;
            }
        }
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Weka notification_id au mark_all.'
        ]);
        exit;
    }

    // Hesabu unread notifications zilizobaki
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $countStmt->execute([$user_id]);
    $unreadCount = (int)$countStmt->fetchColumn();

    echo json_encode([
        'success' => true,
        'unread_count' => $unreadCount
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Kosa limetokea wakati wa kusasisha notification.'
    ]);
}