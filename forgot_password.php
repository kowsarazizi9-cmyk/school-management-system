<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
session_start();
require_once 'db.php';

$error = '';
$success = '';
$step = 1; // مرحله ۱: بررسی کد ملی | مرحله ۲: تعیین رمز جدید
$user_info = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // مرحله ۱: بررسی کد ملی
    if (isset($_POST['check_national_code'])) {
        $national_code = trim($_POST['national_code']);
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE national_code = ?");
        $stmt->execute([$national_code]);
        $user_info = $stmt->fetch();

        if ($user_info) {
            $step = 2; // کد ملی معتبر است، برو به مرحله بعد
        } else {
            $error = 'کاربری با این کد ملی در سیستم یافت نشد.';
        }
    }
    
    // مرحله ۲: تغییر رمز عبور
    if (isset($_POST['submit_reset'])) {
        $national_code = trim($_POST['national_code']);
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $user_captcha = trim($_POST['captcha']);

        // بررسی مجدد کد ملی برای امنیت
        $stmt = $pdo->prepare("SELECT * FROM users WHERE national_code = ?");
        $stmt->execute([$national_code]);
        $user_info = $stmt->fetch();

        if (!isset($_SESSION['captcha_code']) || $user_captcha != $_SESSION['captcha_code']) {
            $error = 'کد امنیتی (کپچا) اشتباه است.';
            $step = 2;
        } elseif (empty($new_password) || strlen($new_password) < 9) {
            $error = 'رمز عبور باید حداقل ۹ کاراکتر و شامل اعداد و حروف باشد.';
            $step = 2;
        } elseif ($new_password !== $confirm_password) {
            $error = 'رمز عبور جدید و تکرار آن با هم مطابقت ندارند.';
            $step = 2;
        } elseif (!$user_info) {
            $error = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';
            $step = 1;
        } else {
            unset($_SESSION['captcha_code']);
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt_update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            
            if ($stmt_update->execute([$hashed_password, $user_info['id']])) {
                $success = 'رمز عبور شما با موفقیت تغییر کرد. در حال انتقال به صفحه ورود...';
                header("refresh:3;url=login.php");
            } else {
                $error = 'خطایی در تغییر رمز عبور رخ داد.';
                $step = 2;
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
  <title>بازیابی رمز عبور | هنرستان نمونه</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <style>
      * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Vazirmatn', Tahoma, sans-serif; }
      body {
          display: flex; align-items: center; justify-content: center; min-height: 100vh;
          background-image: linear-gradient(rgba(10, 42, 82, 0.6), rgba(10, 42, 82, 0.6)), url('images/login-bg.jpg');
          background-size: cover; background-position: center; background-repeat: no-repeat; padding: 20px;
      }
      .reset-box { width: 100%; max-width: 400px; background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
      .reset-header { text-align: center; margin-bottom: 25px; }
      .reset-header h2 { font-size: 20px; color: #0d3b66; margin-bottom: 8px; font-weight: 800; }
      .reset-header p { font-size: 12px; color: #777; line-height: 1.6; }
      .field { margin-bottom: 15px; position: relative; }
      .field label { display: block; font-size: 12px; color: #444; margin-bottom: 5px; font-weight: 600; text-align: right; }
      .field input { width: 100%; padding: 11px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; transition: border 0.3s; background: #f9fafc; color: #333; text-align: right; }
      .field input:focus { border-color: #0d3b66; outline: none; background: #fff; }
      .field input[dir="ltr"] { text-align: center; }
      
      /* دکمه چشم برای رمز عبور */
      .password-container { position: relative; display: flex; align-items: center; width: 100%; }
      .password-container input { padding-left: 45px !important; }
      .toggle-password { position: absolute; left: 12px; cursor: pointer; color: #888; background: none; border: none; height: 100%; display: flex; align-items: center; }
      .toggle-password svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 2; }
      .eye-slash { display: none; }

      /* متن راهنمای رمز عبور */
      .password-hint { display: block; font-size: 11px; color: #999; margin-top: 5px; text-align: right; }

      .btn-submit { width: 100%; padding: 13px; background: #0d3b66; color: #fff; border: none; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
      .btn-submit:hover { background: #0a2a52; }
      .login-link { text-align: center; margin-top: 20px; font-size: 13px; color: #555; border-top: 1px solid #eee; padding-top: 15px; }
      .login-link a { color: #ff6b00; font-weight: bold; text-decoration: none; }
  </style>
</head>
<body>
<div class="reset-box">
    <div class="reset-header">
        <h2>بازیابی رمز عبور</h2>
        <p>جهت بازیابی رمز، ابتدا کد ملی خود را وارد کنید.</p>
    </div>
    <?php if($error): ?>
        <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 12px; text-align: center;"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div style="background: #e6f7ec; color: #17693a; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 12px; text-align: center;"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($step == 1): ?>
        <!-- مرحله ۱: فقط کد ملی -->
        <form method="POST" action="">
            <div class="field">
                <label for="national_code">کد ملی</label>
                <input type="text" id="national_code" name="national_code" placeholder="کد ملی ۱۰ رقمی خود را وارد کنید" required dir="ltr" maxlength="10" autocomplete="off">
            </div>
            <button type="submit" name="check_national_code" class="btn-submit">بررسی کد ملی</button>
        </form>
    <?php endif; ?>

    <?php if ($step == 2 && $user_info): ?>
        <!-- مرحله ۲: تعیین رمز جدید با دکمه چشم -->
        <div class="user-info-box" style="background: #e8f1fd; border: 1px solid #cde0f5; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
            <p style="font-size: 13px; color: #0d3b66; margin-bottom: 5px;">کاربر گرامی <strong><?= htmlspecialchars($user_info['fullname']) ?></strong></p>
            <p style="font-size: 12px; color: #0d3b66;">لطفاً رمز عبور جدید خود را تعیین کنید.</p>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="national_code" value="<?= htmlspecialchars($user_info['national_code']) ?>">
            
            <div class="field">
                <label for="new_password">رمز عبور جدید</label>
                <div class="password-container">
                    <input type="password" id="new_password" name="new_password" placeholder="رمز عبور جدید" required dir="ltr" autocomplete="new-password">
                    <button type="button" class="toggle-password" onclick="togglePassword('new_password', 'eye-1-open', 'eye-1-slash')">
                        <svg id="eye-1-open" class="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg id="eye-1-slash" class="eye-slash" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </button>
                </div>
                <span class="password-hint">رمز باید شامل اعداد و حروف و حداقل ۹ کاراکتر باشد.</span>
            </div>
            
            <div class="field">
                <label for="confirm_password">تکرار رمز عبور جدید</label>
                <div class="password-container">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="تکرار رمز عبور جدید" required dir="ltr" autocomplete="new-password">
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
            
            <button type="submit" name="submit_reset" class="btn-submit">تغییر رمز عبور</button>
        </form>
    <?php endif; ?>
    
    <div class="login-link">
        <a href="login.php">بازگشت به صفحه ورود</a>
    </div>
</div>

<script>
// تابع هوشمند برای نمایش/مخفی کردن هر دو رمز عبور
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