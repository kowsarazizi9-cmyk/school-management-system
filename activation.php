<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
session_start();
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'personnel') {
        header("Location: dashboard_personnel.php");
    } else {
        header("Location: dashboard_student.php");
    }
    exit;
}

$error = '';
$step = 1;
$user_info = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // مرحله ۱: بررسی کد ملی
    if (isset($_POST['check_national_code'])) {
        $national_code = trim($_POST['national_code']);
        
        // ۱. چک کردن اینکه آیا این کاربر قبلاً در سیستم ثبت‌نام کرده است یا نه
        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE national_code = ?");
        $stmt_check->execute([$national_code]);
        if ($stmt_check->rowCount() > 0) {
            $error = 'این کد ملی قبلاً در سیستم ثبت‌نام کرده است. لطفاً از صفحه ورود استفاده کنید.';
        } else {
            // ۲. اگر ثبت‌نام نکرده بود، بررسی می‌کنیم که در لیست مجاز مدرسه هست یا نه
            $stmt = $pdo->prepare("SELECT * FROM allowed_users WHERE national_code = ?");
            $stmt->execute([$national_code]);
            $user_info = $stmt->fetch();

            if ($user_info) {
                if ($user_info['is_registered'] == 1) {
                    $error = 'این کد ملی قبلاً فعال‌سازی شده است. لطفاً از صفحه ورود استفاده کنید.';
                } else {
                    $step = 2; // مجاز به ادامه است
                }
            } else {
                $error = 'کد ملی شما در لیست مدرسه یافت نشد. لطفاً با دفتر مدرسه تماس بگیرید.';
            }
        }
    }
    
    // مرحله ۲: ثبت رمز و فعال‌سازی
    if (isset($_POST['submit_activation'])) {
        $national_code = trim($_POST['national_code']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $user_captcha = trim($_POST['captcha']);

        $stmt = $pdo->prepare("SELECT * FROM allowed_users WHERE national_code = ?");
        $stmt->execute([$national_code]);
        $user_info = $stmt->fetch();

        if (!isset($_SESSION['captcha_code']) || $user_captcha != $_SESSION['captcha_code']) {
            $error = 'کد امنیتی (کپچا) اشتباه است.';
            $step = 2;
        } elseif (empty($password) || strlen($password) < 9) {
            $error = 'رمز عبور باید حداقل ۹ کاراکتر و شامل اعداد و حروف باشد.';
            $step = 2;
        } elseif ($password !== $confirm_password) {
            $error = 'رمز عبور و تکرار آن مطابقت ندارند.';
            $step = 2;
        } elseif (!$user_info || $user_info['is_registered'] == 1) {
            $error = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';
            $step = 1;
        } else {
            unset($_SESSION['captcha_code']);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                // تلاش برای درج کاربر جدید
                $stmt_insert = $pdo->prepare("INSERT INTO users (fullname, national_code, password, role, field_of_study) VALUES (?, ?, ?, ?, ?)");
                $stmt_insert->execute([$user_info['fullname'], $user_info['national_code'], $hashed_password, $user_info['role'], $user_info['field_of_study']]);
                
                // آپدیت وضعیت در جدول مجاز
                $pdo->prepare("UPDATE allowed_users SET is_registered = 1 WHERE id = ?")->execute([$user_info['id']]);
                
                $user_id = $pdo->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['fullname'] = $user_info['fullname'];
                $_SESSION['role'] = $user_info['role'];
                $_SESSION['field_of_study'] = $user_info['field_of_study'];

                $stmt_sess = $pdo->prepare("INSERT INTO user_sessions (user_id, session_id, ip_address, user_agent) VALUES (?, ?, ?, ?)");
                $stmt_sess->execute([$user_id, session_id(), $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);

                if ($user_info['role'] === 'personnel') {
                    header("Location: dashboard_personnel.php");
                } else {
                    header("Location: dashboard_student.php");
                }
                exit;
                
            } catch (PDOException $e) {
                // اگر دیتابیس خطای تکراری بودن داد (به عنوان پلن ب)
                if ($e->getCode() == 23000) {
                    $error = 'این کد ملی قبلاً در سیستم ثبت‌نام شده است. لطفاً از صفحه ورود استفاده کنید.';
                } else {
                    $error = 'خطایی در فعال‌سازی رخ داد. لطفاً با مدیر تماس بگیرید.';
                }
                $step = 1;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>فعال‌سازی حساب | هنرستان نمونه</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <style>
      * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Vazirmatn', Tahoma, sans-serif; }
      body {
          display: flex; align-items: center; justify-content: center; min-height: 100vh;
          background-image: linear-gradient(rgba(10, 42, 82, 0.6), rgba(10, 42, 82, 0.6)), url('images/login-bg.jpg');
          background-size: cover; background-position: center; background-repeat: no-repeat; padding: 20px;
      }
      .activation-box { width: 100%; max-width: 420px; background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
      .activation-header { text-align: center; margin-bottom: 25px; }
      .activation-header h2 { font-size: 22px; color: #0d3b66; margin-bottom: 6px; font-weight: 800; }
      .activation-header p { font-size: 13px; color: #777; }
      .field { margin-bottom: 15px; }
      .field label { display: block; font-size: 13px; color: #444; margin-bottom: 6px; font-weight: 600; text-align: right; }
      .field input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; text-align: right; }
      .field input:focus { border-color: #0d3b66; outline: none; }
      .field input[dir="ltr"] { text-align: center; }
      .password-hint { display: block; font-size: 11px; color: #999; margin-top: 5px; text-align: right; }
      .password-container { position: relative; display: flex; align-items: center; width: 100%; }
      .password-container input { padding-left: 45px !important; }
      .toggle-password { position: absolute; left: 12px; cursor: pointer; color: #888; background: none; border: none; height: 100%; display: flex; align-items: center; }
      .toggle-password svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 2; }
      .eye-slash { display: none; }
      .user-info-box { background: #e8f1fd; border: 1px solid #cde0f5; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
      .user-info-box p { font-size: 13px; color: #0d3b66; margin-bottom: 5px; }
      .user-info-box p strong { font-weight: 800; }
      .btn-submit { width: 100%; padding: 14px; background: #0d3b66; color: #fff; border: none; border-radius: 8px; font-weight: bold; font-size: 15px; cursor: pointer; transition: 0.3s; }
      .btn-submit:hover { background: #0a2a52; }
      .login-link { text-align: center; margin-top: 20px; font-size: 13px; color: #555; border-top: 1px solid #eee; padding-top: 15px; }
      .login-link a { color: #ff6b00; font-weight: bold; text-decoration: none; }
  </style>
</head>
<body>
<div class="activation-box">
    <div class="activation-header">
        <h2>فعال‌سازی حساب کاربری</h2>
        <p>سیستم به صورت خودکار نوع حساب شما را تشخیص می‌دهد.</p>
    </div>
    <?php if($error): ?>
        <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; text-align: center;"><?= $error ?></div>
    <?php endif; ?>
    
    <?php if ($step == 1): ?>
        <form method="POST" action="">
            <div class="field">
                <label>کد ملی خود را وارد کنید</label>
                <input type="text" name="national_code" placeholder="کد ملی ۱۰ رقمی" required dir="ltr" maxlength="10">
            </div>
            <button type="submit" name="check_national_code" class="btn-submit">بررسی و ادامه</button>
        </form>
    <?php endif; ?>
    
    <?php if ($step == 2 && $user_info): ?>
        <div class="user-info-box">
            <p>نام: <strong><?= htmlspecialchars($user_info['fullname']) ?></strong></p>
            <p>نقش: <strong><?= $user_info['role'] === 'student' ? 'دانش‌آموز' : 'پرسنل / معلم' ?></strong></p>
            <?php if ($user_info['role'] === 'student'): ?>
                <p>رشته: <strong><?= htmlspecialchars($user_info['field_of_study']) ?></strong></p>
            <?php endif; ?>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="national_code" value="<?= htmlspecialchars($user_info['national_code']) ?>">
            
            <div class="field">
                <label>رمز عبور جدید</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" placeholder="رمز عبور دلخواه" required dir="ltr">
                    <button type="button" class="toggle-password" onclick="togglePassword('password', 'eye-1-open', 'eye-1-slash')">
                        <svg id="eye-1-open" class="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg id="eye-1-slash" class="eye-slash" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </button>
                </div>
                <span class="password-hint">رمز باید شامل اعداد و حروف و حداقل ۹ کاراکتر باشد.</span>
            </div>
            
            <div class="field">
                <label>تکرار رمز عبور</label>
                <div class="password-container">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="تکرار رمز عبور" required dir="ltr">
                    <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', 'eye-2-open', 'eye-2-slash')">
                        <svg id="eye-2-open" class="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg id="eye-2-slash" class="eye-slash" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </button>
                </div>
            </div>
            
            <div class="field">
                <label>کد امنیتی</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <img src="captcha.php?t=<?= time() ?>" alt="کپچا" onclick="this.src='captcha.php?t='+Math.random()" style="height: 42px; border-radius: 8px; cursor: pointer;">
                    <input type="text" name="captcha" placeholder="عدد را وارد کنید" required dir="ltr" style="flex: 1; padding: 12px; text-align: center;">
                </div>
            </div>
            
            <button type="submit" name="submit_activation" class="btn-submit">تایید و فعال‌سازی حساب</button>
        </form>
    <?php endif; ?>
    
    <div class="login-link">
        قبلاً حساب خود را فعال کرده‌اید؟ <a href="login.php">وارد شوید</a>
    </div>
</div>
<script>
function togglePassword(inputId, eyeOpenId, eyeSlashId) {
    var passInput = document.getElementById(inputId);
    var eyeOpen = document.getElementById(eyeOpenId);
    var eyeSlash = document.getElementById(eyeSlashId);
    if (passInput.type === "password") {
        passInput.type = "text";
        eyeOpen.style.display = 'none';
        eyeSlash.style.display = 'block';
    } else {
        passInput.type = "password";
        eyeOpen.style.display = 'block';
        eyeSlash.style.display = 'none';
    }
}
</script>
</body>
</html>