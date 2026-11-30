<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'personnel') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>داشبورد معلم | هنرستان</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
      /* استایل اختصاصی برای کارت‌های فعالیت */
      .activity-grid {
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          gap: 20px;
          padding: 0 30px 25px;
      }
      
      .activity-card {
          background: #fff;
          border-radius: 12px;
          padding: 20px;
          border: 1px solid var(--border-color);
          box-shadow: 0 4px 15px rgba(0,0,0,0.02);
          display: flex;
          flex-direction: column;
          justify-content: space-between;
      }
      
      .activity-card-header {
          display: flex;
          align-items: center;
          gap: 10px;
          margin-bottom: 15px;
          font-weight: 800;
          color: var(--primary-dark);
          font-size: 15px;
      }
      
      .activity-card-header .icon {
          font-size: 24px;
      }
      
      .activity-stats {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-top: 10px;
      }
      
      .activity-stats span {
          font-size: 13px;
          color: var(--text-muted);
      }
      
      .activity-stats strong {
          font-size: 20px;
          color: var(--orange);
      }

      /* استایل دکمه‌های میانبر */
      .quick-actions {
          padding: 0 30px 30px;
      }
      .quick-actions-grid {
          display: flex;
          gap: 15px;
          flex-wrap: wrap;
      }
      .quick-btn {
          padding: 12px 25px;
          border-radius: 8px;
          font-size: 14px;
          font-weight: 700;
          text-decoration: none;
          transition: all 0.3s;
          display: inline-block;
          border: none;
          cursor: pointer;
      }
      .quick-btn-blue { background: #0d3b66; color: #fff; }
      .quick-btn-blue:hover { background: #0a2a52; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13,59,102,0.3); }
      
      .quick-btn-orange { background: #ff6b00; color: #fff; }
      .quick-btn-orange:hover { background: #e65c00; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,0,0.3); }

      /* ریسپانسیو */
      @media (max-width: 1100px) {
          .activity-grid { grid-template-columns: repeat(2, 1fr); }
      }
      @media (max-width: 600px) {
          .activity-grid { grid-template-columns: 1fr; }
          .quick-actions-grid { flex-direction: column; }
      }
  </style>
</head>
<body>

<div class="app-container">
    <!-- سایدبار معلم -->
    <aside class="sidebar">
        <a href="dashboard_personnel.php" class="sidebar-logo">
            <span class="logo-icon">م</span>
            <span class="logo-text">هنرستان نمونه</span>
        </a>

        <nav class="nav-menu">
            <a href="dashboard_personnel.php" class="nav__link active">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>داشبورد</span>
            </a>
            <a href="teacher_classes.php" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>مدیریت کلاس‌ها</span>
            </a>
            <a href="teacher_exams.php" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <span>مدیریت آزمون‌ها</span>
            </a>
            <a href="teacher_content.php" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                <span>محتوای آموزشی</span>
            </a>
            <a href="teacher_announcements.php" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                <span>اطلاعیه‌ها</span>
            </a>
            <!-- لینک پروفایل معلم -->
            <a href="teacher_profile.php" class="nav__link">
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
        <!-- نوار بالا -->
        <header class="topbar">
            <form class="topbar-search" action="#" method="GET">
                <input type="text" placeholder="جستجو در سامانه...">
                <button type="submit" class="search-btn">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>
            </form>
            <div class="topbar-profile">
                <h4><?= $_SESSION['fullname'] ?></h4>
                <img src="images/default-avatar.png" alt="profile">
            </div>
        </header>

        <!-- بنر خوش‌آمدگویی -->
        <div class="welcome-banner" style="background-image: linear-gradient(to left, rgba(13, 59, 102, 0.9), rgba(13, 59, 102, 0.4)), url('images/teacher-bg.jpg');">
            <h2>خوش آمدید، <?= $_SESSION['fullname'] ?></h2>
            <p>به پنل مدیریت معلم خوش آمدید. امروز چه کاری انجام می‌دهیم؟</p>
        </div>

        <!-- بخش خلاصه فعالیت‌ها -->
        <div class="activity-grid">
            <div class="activity-card">
                <div class="activity-card-header"><span class="icon">✅</span> آزمون‌های تصحیح شده</div>
                <div class="activity-stats"><span>تعداد:</span><strong>۵</strong></div>
            </div>
            <div class="activity-card">
                <div class="activity-card-header"><span class="icon">⏳</span> در انتظار تصحیح</div>
                <div class="activity-stats"><span>تعداد:</span><strong>۲</strong></div>
            </div>
            <div class="activity-card">
                <div class="activity-card-header"><span class="icon">✉️</span> پیام‌های دریافتی</div>
                <div class="activity-stats"><span>پیام جدید:</span><strong>۴</strong></div>
            </div>
            <div class="activity-card">
                <div class="activity-card-header"><span class="icon">🛒</span> فروشگاه</div>
                <div class="activity-stats"><span>سفارشات:</span><strong>۳</strong></div>
            </div>
        </div>

        <!-- بخش عملیات سریع -->
        <div class="quick-actions">
            <div class="panel-box" style="padding: 25px;">
                <h3 class="panel-title" style="border: none; padding: 0 0 15px 0; font-size: 16px;">عملیات سریع</h3>
                <div class="quick-actions-grid">
                    <a href="teacher_classes.php" class="quick-btn quick-btn-blue">مدیریت کلاس‌ها</a>
                    <a href="teacher_exams.php" class="quick-btn quick-btn-orange">ساخت آزمون جدید</a>
                    <a href="teacher_content.php" class="quick-btn quick-btn-blue">آپلود محتوا</a>
                    <a href="teacher_announcements.php" class="quick-btn quick-btn-orange">ارسال اطلاعیه</a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'footer_panel.php'; ?>