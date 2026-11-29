<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

require_once 'db.php';
$stmt_img = $pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
$stmt_img->execute([$_SESSION['user_id']]);
$user_img = $stmt_img->fetch();
$profile_image = !empty($user_img['profile_image']) ? $user_img['profile_image'] : 'images/default-avatar.png';

$is_personnel = ($_SESSION['role'] === 'personnel');
$user_name = $_SESSION['fullname'];
$user_field = $_SESSION['field_of_study'] ?? 'دانش‌آموز';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>پنل کاربری | هنرستان</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="app">
  <!-- سایدبار -->
  <aside class="sidebar">
    <a href="dashboard_student.php" class="sidebar-logo">
      <span class="logo-icon">م</span>
      <span class="logo-text">سامانه آموزشی</span>
    </a>

    <nav class="nav">
      <a href="dashboard_student.php" class="nav__link <?= $current_page == 'dashboard_student.php' ? 'active' : '' ?>">
        <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        <span>داشبورد</span>
      </a>
      
      <?php if ($is_personnel): ?>
          <a href="#" class="nav__link"><svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg><span>مدیریت آزمون‌ها</span></a>
      <?php else: ?>
          <a href="#" class="nav__link"><svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg><span>آزمون‌های من</span></a>
          <a href="student_content.php" class="nav__link <?= $current_page == 'student_content.php' ? 'active' : '' ?>"><svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg><span>محتوای آموزشی</span></a>
          <a href="student_communication.php" class="nav__link <?= $current_page == 'student_communication.php' ? 'active' : '' ?>"><svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg><span>ارتباطات</span></a>
          <a href="student_profile.php" class="nav__link <?= $current_page == 'student_profile.php' ? 'active' : '' ?>"><svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg><span>پروفایل</span></a>
      <?php endif; ?>
      
      <a href="logout.php" class="nav__link logout">
          <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
          <span>خروج از حساب</span>
      </a>
    </nav>
  </aside>

  <div class="main-wrap">
    <!-- نوار بالا (با پروفایل و اسم) -->
    <header class="topbar">
        <div class="topbar-profile">
            <img src="<?= $profile_image ?>" alt="profile">
            <div>
                <h4><?= $user_name ?></h4>
                <span><?= $user_field ?></span>
            </div>
        </div>
        
        <div class="topbar-search">
            <input type="text" placeholder="جستجو در سامانه...">
        </div>
        
        <div class="topbar-icons">
            <span>🔔</span>
            <span>🌙</span>
        </div>
    </header>

    <main>