<?php
// جلوگیری از کش شدن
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $national_code = trim($_POST['national_code']);
    $password = $_POST['password'];
    $user_captcha = trim($_POST['captcha']);

    if (!isset($_SESSION['captcha_code']) || $user_captcha != $_SESSION['captcha_code']) {
        $error = 'کد امنیتی (کپچا) اشتباه است.';
    } elseif (empty($national_code) || empty($password)) {
        $error = 'لطفاً کد ملی و رمز عبور را وارد کنید.';
    } else {
        unset($_SESSION['captcha_code']);
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE national_code = ?");
        $stmt->execute([$national_code]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['field_of_study'] = $user['field_of_study'];

            $stmt_sess = $pdo->prepare("INSERT INTO user_sessions (user_id, session_id, ip_address, user_agent) VALUES (?, ?, ?, ?)");
            $stmt_sess->execute([$user['id'], session_id(), $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);

            if ($user['role'] === 'personnel') {
                header("Location: dashboard_personnel.php");
            } else {
                header("Location: dashboard_student.php");
            }
            exit;
        } else {
            $error = 'کد ملی یا رمز عبور اشتباه است.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ورود | هنرستان نمونه</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <style>
      *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Vazirmatn', Tahoma, sans-serif !important; }
      
      body {
          display: flex; align-items: center; justify-content: center; min-height: 100vh;
          background-image: url('images/login-bg.jpg');
          background-size: cover; background-position: center; background-repeat: no-repeat;
          padding: 20px;
      }

      .login-box {
          width: 100%; max-width: 400px; background: #ffffff;
          border-radius: 12px; padding: 35px 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      }

      .login-header { text-align: center; margin-bottom: 30px; }
      .login-header h2 { font-size: 22px; color: #0d3b66; margin-bottom: 8px; font-weight: 800; }
      .login-header p { font-size: 13px; color: #888; }

      .field { margin-bottom: 20px; position: relative; }
      .field label { display: block; font-size: 13px; color: #444; margin-bottom: 6px; font-weight: 600; text-align: right; }
      
      .field input[type="text"], .field input[type="password"] { 
          width: 100%; padding: 13px 15px; border: 1px solid #ddd; border-radius: 8px; 
          font-size: 14px; transition: border 0.3s; background: #f9fafc; color: #333;
          text-align: right; direction: rtl;
      }
      .field input:focus { border-color: #0d3b66; outline: none; background: #fff; }
      #national_code { text-align: right; direction: ltr; }

      /* فیلد رمز عبور با دکمه چشم */
      .password-container { position: relative; display: flex; align-items: center; width: 100%; }
      .password-container input { padding-left: 45px !important; }
      .toggle-password { position: absolute; left: 12px; cursor: pointer; color: #888; background: none; border: none; height: 100%; display: flex; align-items: center; }
      .toggle-password svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 2; }
      .eye-slash { display: none; }

      /* متن راهنمای رمز عبور */
      .password-hint { display: block; font-size: 11px; color: #999; margin-top: 5px; text-align: right; }

      .forgot-pass { display: flex; justify-content: flex-start; margin-bottom: 20px; }
      .forgot-pass a { font-size: 12px; color: #0d3b66; text-decoration: none; font-weight: 600; }
      .forgot-pass a:hover { text-decoration: underline; }
      
      /* کپچا */
      .captcha-row { display: flex; gap: 10px; align-items: center; width: 100%; }
      .captcha-row img { height: 45px; border-radius: 8px; border: 1px solid #ddd; cursor: pointer; min-width: 120px; }
      .captcha-row input { flex: 1; padding: 13px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; text-align: center; direction: ltr; }

      .btn-submit { 
          width: 100%; padding: 15px; background: #0d3b66; color: #fff; 
          border: none; border-radius: 8px; font-weight: bold; font-size: 16px; 
          cursor: pointer; transition: 0.3s;
      }
      .btn-submit:hover { background: #0a2a52; }

      .activation-link { text-align: center; margin-top: 25px; font-size: 13px; color: #555; border-top: 1px solid #eee; padding-top: 20px; }
      .activation-link a { color: #ff6b00; font-weight: bold; text-decoration: none; }
      .home-link { text-align: center; margin-top: 15px; }
      .home-link a { font-size: 13px; color: #777; text-decoration: none; transition: 0.3s; }
      .home-link a:hover { color: #0d3b66; }
  </style>
</head>
<body>

<div class="login-box">
    
    <div class="login-header">
        <h2>ورود به سامانه</h2>
        <p>جهت ورود، کد ملی و رمز عبور خود را وارد کنید.</p>
    </div>

    <?php if($error): ?>
        <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; text-align: center;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" autocomplete="off">
        
        <div class="field">
            <label>کد ملی</label>
            <input type="text" id="national_code" name="national_code" placeholder="کد ملی ۱۰ رقمی" required dir="ltr" maxlength="10" autocomplete="off">
        </div>
        
        <div class="field">
            <label>رمز عبور</label>
            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="رمز عبور" required dir="ltr" autocomplete="new-password">
                <button type="button" class="toggle-password" onclick="togglePassword()">
                    <svg class="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    <svg class="eye-slash" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                </button>
            </div>
            <span class="password-hint">رمز عبور باید شامل اعداد و حروف و حداقل ۹ کاراکتر باشد.</span>
        </div>

        <div class="forgot-pass">
            <a href="forgot_password.php">رمز عبور خود را فراموش کرده‌اید؟</a>
        </div>

        <div class="field">
            <label>کد امنیتی (عدد)</label>
            <div class="captcha-row">
                <img src="captcha.php?t=<?= time() ?>" alt="کپچا" onclick="this.src='captcha.php?t='+Math.random()">
                <input type="text" name="captcha" placeholder="عدد را وارد کنید" required dir="ltr" autocomplete="off">
            </div>
        </div>
        
        <button type="submit" class="btn-submit">ورود به سامانه</button>
    </form>

    <!-- 🌟 متن راهنما تغییر کرد -->
    <div class="activation-link">
        ابتدا حساب خود را <a href="activation.php">فعال‌سازی کنید</a>.
    </div>
    
    <div class="home-link">
        <a href="index.php">بازگشت به صفحه اصلی سایت</a>
    </div>
</div>

<script>
function togglePassword() {
    var passInput = document.getElementById("password");
    var eyeOpen = document.querySelector('.eye-open');
    var eyeSlash = document.querySelector('.eye-slash');
    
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