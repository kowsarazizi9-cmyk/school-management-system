<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

require_once 'db.php';
$stmt_img = $pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
$stmt_img->execute([$_SESSION['user_id']]);
$user_img = $stmt_img->fetch();
$profile_image = !empty($user_img['profile_image']) ? $user_img['profile_image'] : 'images/default-avatar.png';

$user_name = $_SESSION['fullname'];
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
</head>
<body>

<div class="app-container">
    <aside class="sidebar">
        <a href="dashboard_student.php" class="sidebar-logo">
            <span class="logo-icon">م</span>
            <span class="logo-text">هنرستان نمونه</span>
        </a>

        <nav class="nav-menu">
            <a href="dashboard_student.php" class="nav__link <?= $current_page == 'dashboard_student.php' ? 'active' : '' ?>">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>داشبورد</span>
            </a>
            <a href="#" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <span>آزمون</span>
            </a>
            <a href="#" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"></line><line x1="18" y1="20" x2="18" y2="4"></line><line x1="6" y1="20" x2="6" y2="16"></line></svg>
                <span>کارنامه</span>
            </a>
            <a href="student_content.php" class="nav__link <?= $current_page == 'student_content.php' ? 'active' : '' ?>">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                <span>محتوای آموزشی</span>
            </a>
            <a href="student_profile.php" class="nav__link <?= $current_page == 'student_profile.php' ? 'active' : '' ?>">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                <span>پروفایل</span>
            </a>
            <a href="logout.php" class="nav__link logout">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>خروج از حساب</span>
            </a>
        </nav>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <form class="topbar-search" action="search.php" method="GET">
                <input type="text" name="q" placeholder="جستجو در سامانه..." required>
                <button type="submit" class="search-btn">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>
            
            <!--  بخش پروفایل بدون کلمه خوش آمدید -->
            <div class="topbar-profile">
                <h4><?= $user_name ?></h4>
                <img src="<?= $profile_image ?>" alt="profile">
            </div>
        </header>