<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'personnel') {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['user_id'];

// گرفتن اطلاعات معلم (درس‌هاش)
$stmt = $pdo->prepare("SELECT fullname, field_of_study, general_subjects, specialized_subjects FROM users WHERE id = ?");
$stmt->execute([$teacher_id]);
$teacher = $stmt->fetch();

// گرفتن کلاس‌های این معلم
$stmt = $pdo->prepare("
    SELECT c.id, c.class_name, c.field_of_study, c.created_at,
           (SELECT COUNT(*) FROM class_enrollments ce WHERE ce.class_id = c.id) AS student_count
    FROM classes c
    WHERE c.teacher_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$teacher_id]);
$classes = $stmt->fetchAll();

// جدا کردن درس‌ها (اگه با کاما ذخیره شدن)
$general_subjects = array_filter(array_map('trim', explode(',', $teacher['general_subjects'] ?? '')));
$specialized_subjects = array_filter(array_map('trim', explode(',', $teacher['specialized_subjects'] ?? '')));
$all_subjects = array_merge($general_subjects, $specialized_subjects);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مدیریت کلاس‌ها | هنرستان</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
      .classes-container { padding: 25px 30px; }
      .classes-grid {
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 20px;
          margin-top: 20px;
      }
      .class-card {
          background: #fff;
          border-radius: 14px;
          padding: 22px;
          border: 1px solid var(--border-color, #e5e7eb);
          box-shadow: 0 4px 15px rgba(0,0,0,0.04);
          transition: all 0.3s;
          text-decoration: none;
          color: inherit;
          display: flex;
          flex-direction: column;
          gap: 12px;
      }
      .class-card:hover {
          transform: translateY(-4px);
          box-shadow: 0 10px 25px rgba(13,59,102,0.12);
          border-color: var(--orange, #ff6b00);
      }
      .class-card__title {
          font-size: 17px;
          font-weight: 800;
          color: var(--primary-dark, #0d3b66);
          display: flex;
          align-items: center;
          gap: 10px;
      }
      .class-card__icon {
          width: 40px; height: 40px;
          border-radius: 10px;
          background: #eef4fb;
          display: flex; align-items: center; justify-content: center;
          font-size: 20px;
      }
      .class-card__meta {
          display: flex;
          justify-content: space-between;
          font-size: 13px;
          color: var(--text-muted, #6b7280);
      }
      .class-card__meta strong { color: var(--orange, #ff6b00); font-size: 15px; }
      .class-card__btn {
          margin-top: 6px;
          padding: 9px 0;
          text-align: center;
          border-radius: 8px;
          background: #0d3b66;
          color: #fff;
          font-size: 13px;
          font-weight: 700;
      }
      .empty-state {
          text-align: center;
          padding: 60px 20px;
          color: var(--text-muted, #6b7280);
          background: #fff;
          border-radius: 14px;
          border: 1px dashed #d1d5db;
      }
      .empty-state .big { font-size: 40px; margin-bottom: 10px; }
      .subject-badges {
          display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 5px;
      }
      .badge {
          font-size: 12px; padding: 5px 12px; border-radius: 20px;
          background: #fff3e6; color: #d95a00; font-weight: 700;
      }
      @media (max-width: 900px) { .classes-grid { grid-template-columns: repeat(2,1fr); } }
      @media (max-width: 600px) { .classes-grid { grid-template-columns: 1fr; } }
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
            <a href="dashboard_personnel.php" class="nav__link">
                <svg class="nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>داشبورد</span>
            </a>
            <a href="teacher_classes.php" class="nav__link active">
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
        <header class="topbar">
            <form class="topbar-search" action="#" method="GET">
                <input type="text" placeholder="جستجو در سامانه...">
                <button type="submit" class="search-btn">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>
            </form>
            <div class="topbar-profile">
                <h4><?= htmlspecialchars($_SESSION['fullname']) ?></h4>
                <img src="images/default-avatar.png" alt="profile">
            </div>
        </header>

        <div class="classes-container">
            <div class="panel-box" style="padding: 25px;">
                <h3 class="panel-title" style="border: none; padding: 0 0 10px 0; font-size: 18px;">
                    مدیریت کلاس‌های من
                </h3>
                <p style="font-size: 13px; color: var(--text-muted, #6b7280); margin: 0;">
                    رشته: <strong><?= htmlspecialchars($teacher['field_of_study'] ?? '—') ?></strong>
                </p>
                <?php if (!empty($all_subjects)): ?>
                <div class="subject-badges" style="margin-top: 12px;">
                    <?php foreach ($all_subjects as $sub): ?>
                        <span class="badge">📘 <?= htmlspecialchars($sub) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <?php if (empty($classes)): ?>
                <div class="empty-state" style="margin-top: 20px;">
                    <div class="big">📭</div>
                    <p>هنوز هیچ کلاسی برای شما تعریف نشده است.</p>
                    <p style="font-size: 12px;">لطفاً با مدیر پرتال تماس بگیرید.</p>
                </div>
            <?php else: ?>
                <div class="classes-grid">
                    <?php foreach ($classes as $cls): ?>
                        <a href="teacher_class_students.php?class_id=<?= $cls['id'] ?>" class="class-card">
                            <div class="class-card__title">
                                <span class="class-card__icon">🏫</span>
                                <?= htmlspecialchars($cls['class_name']) ?>
                            </div>
                            <div class="class-card__meta">
                                <span>رشته: <?= htmlspecialchars($cls['field_of_study']) ?></span>
                                <span>دانش‌آموز: <strong><?= $cls['student_count'] ?></strong></span>
                            </div>
                            <div class="class-card__btn">ورود به کلاس →</div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer_panel.php'; ?>
</body>
</html>