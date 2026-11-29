<?php
session_start();
require_once 'db.php';

// اگر کاربر روی دکمه خروج از یک دستگاه خاص کلیک کرد
if (isset($_GET['kill_session']) && isset($_SESSION['user_id'])) {
    $session_db_id = intval($_GET['kill_session']);
    $user_id = $_SESSION['user_id'];
    
    // حذف سشن از دیتابیس
    $stmt = $pdo->prepare("DELETE FROM user_sessions WHERE id = ? AND user_id = ?");
    $stmt->execute([$session_db_id, $user_id]);
    
    header("Location: student_profile.php");
    exit;
}

// خروج کامل از حساب
if (isset($_SESSION['user_id'])) {
    $current_session = session_id();
    $stmt = $pdo->prepare("DELETE FROM user_sessions WHERE session_id = ?");
    $stmt->execute([$current_session]);
}

session_destroy();
header("Location: index.php");
exit;
?>