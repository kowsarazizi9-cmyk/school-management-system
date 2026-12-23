<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'personnel') {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['user_id'];
$class_id = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;

if ($class_id <= 0) {
    header("Location: teacher_classes.php");
    exit;
}

// اطمینان از اینکه این کلاس متعلق به همین معلمه
$stmt = $pdo->prepare("SELECT id, class_name, field_of_study FROM classes WHERE id = ? AND teacher_id = ?");
$stmt->execute([$class_id, $teacher_id]);
$class = $stmt->fetch();

if (!$class) {
    header("Location: teacher_classes.php");
    exit;
}

// لیست دانش‌آموزان این کلاس
$stmt = $pdo->prepare("
    SELECT u.id, u.fullname, u.national_code, u.phone, u.profile_image, ce.enrolled_at
    FROM class_enrollments ce
    JOIN users u ON u.id = ce.student_id
    WHERE ce.class_id = ?
    ORDER BY u.fullname ASC
");
$stmt->execute([$class_id]);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($class['class_name']) ?> | دانش‌آموزان</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
      .students-container { padding: 25px 30px; }
      .back-link {
          display: inline-flex; align-items: center; gap: 6px;
          text-decoration: none; color: #0d3b66; font-weight: 700;
          font-size: 14px; margin-bottom: 15px;
      }
      .back-link:hover { color: #ff6b00; }
      .students-table-wrap {
          background: #fff; border-radius: 14px; overflow: hidden;
          border: 1px solid var(--border-color, #e5e7eb);
          box-shadow: 0 4px 15px rgba(0,0,0,0.04);
      }
      table.students-table {
          width: 100%; border-collapse: collapse; font-size: 14px;
      }
      table.students-table thead {
          background: #0d3b66; color: #fff;
      }
      table.students-table th {
          padding: 14px 12px; text-align: right; font-weight: 700; font-size: 13px;
      }
      table.students-table td {
          padding: 12px; border-bottom: 1px solid #f0f2f5; text-align: right;
      }
      table.students-table tbody tr:last-child td { border-bottom: none; }
      table.students-table tbody tr:hover { background: #f9fbff; }
      .row-num {
          width: 40px; height: 30px; border-radius: 8px;
          background: #eef4fb; color: #0d3b66; font-weight: 800;
          display: inline-flex; align-items: center; justify-content: center;
          font-size: 13px;
      }
      .avatar-sm {
          width: 34px; height: 34px; border-radius: 50%;
          object-fit: cover; border: 2px solid #eef4fb;
      }
      .status-badge {
          display: inline-block; padding: 4px 12px; border-radius: 20px;
          font-size: 12px; font-weight: 700;
          background: #e6f7ec; color: #1a7f37;
      }
      .empty-state {
          text-align: center; padding: 50px 20px;
          color: var(--text-muted, #6b7280);
      }
      .empty-state .big { font-size: 40px; margin-bottom: 10px; }
  </style>
</head>
<body>

<div class="app-container">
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

        <div class="students-container">
            <a href="teacher_classes.php" class="back-link">→ بازگشت به لیست کلاس‌ها</a>

            <div class="panel-box" style="padding: 20px 25px; margin-bottom: 20px;">
                <h3 class="panel-title" style="border: none; padding: 0; font-size: 18px;">
                    🏫 <?= htmlspecialchars($class['class_name']) ?>
                </h3>
                <p style="font-size: 13px; color: #6b7280; margin: 8px 0 0;">
                    رشته: <strong><?= htmlspecialchars($class['field_of_study']) ?></strong>
                    &nbsp;|&nbsp;
                    تعداد دانش‌آموزان: <strong><?= count($students) ?></strong>
                </p>
            </div>

            <?php if (empty($students)): ?>
                <div class="students-table-wrap">
                    <div class="empty-state">
                        <div class="big">👥</div>
                        <p>هیچ دانش‌آموزی در این کلاس ثبت‌نام نشده است.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="students-table-wrap">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>نام و نام خانوادگی</th>
                                <th>کد ملی</th>
                                <th>شماره تماس</th>
                                <th>تاریخ ثبت‌نام</th>
                                <th>وضعیت</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($students as $s): ?>
                                <tr>
                                    <td><span class="row-num"><?= $i++ ?></span></td>
                                    <td style="display: flex; align-items: center; gap: 10px;">
                                        <img class="avatar-sm" src="<?= htmlspecialchars($s['profile_image'] ?: 'images/default-avatar.png') ?>" alt="">
                                        <strong><?= htmlspecialchars($s['fullname']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($s['national_code']) ?></td>
                                    <td><?= htmlspecialchars($s['phone'] ?: '—') ?></td>
                                    <td><?= htmlspecialchars(substr($s['enrolled_at'], 0, 10)) ?></td>
                                    <td><span class="status-badge">فعال</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer_panel.php'; ?>
</body>
</html>