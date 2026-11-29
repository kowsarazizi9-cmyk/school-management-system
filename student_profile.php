<?php 
include 'header_panel.php'; 
require_once 'db.php';

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// --- ۱. آپلود عکس پروفایل ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_image'])) {
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $upload_dir = 'images/profiles/';
            
            // ساخت پوشه اگر وجود نداره
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            
            $dest_path = $upload_dir . $new_filename;
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $dest_path)) {
                // آپدیت دیتابیس
                $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                $stmt->execute([$dest_path, $user_id]);
                $success_msg = "عکس پروفایل با موفقیت تغییر کرد.";
            } else { $error_msg = "خطا در آپلود عکس."; }
        } else { $error_msg = "فرمت عکس مجاز نیست. (فقط jpg, png, gif)"; }
    }
}

// --- ۲. ویرایش اطلاعات شخصی ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_info'])) {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    
    $stmt = $pdo->prepare("UPDATE users SET fullname = ?, phone = ? WHERE id = ?");
    if ($stmt->execute([$fullname, $phone, $user_id])) {
        $_SESSION['fullname'] = $fullname; // آپدیت سشن
        $success_msg = "اطلاعات شخصی با موفقیت بروزرسانی شد.";
    } else { $error_msg = "خطا در بروزرسانی اطلاعات."; }
}

// --- ۳. تغییر رمز عبور ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (password_verify($current_pass, $user['password'])) {
        if ($new_pass === $confirm_pass) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $user_id]);
            $success_msg = "رمز عبور با موفقیت تغییر کرد.";
        } else { $error_msg = "رمز عبور جدید و تکرار آن یکسان نیستند."; }
    } else { $error_msg = "رمز عبور فعلی اشتباه است."; }
}

// گرفتن اطلاعات کاربر برای نمایش در فرم
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

// گرفتن دستگاه‌های وارد شده
$stmt_sessions = $pdo->prepare("SELECT * FROM user_sessions WHERE user_id = ? ORDER BY last_activity DESC");
$stmt_sessions->execute([$user_id]);
$sessions = $stmt_sessions->fetchAll();
?>

<main>
    <div class="section" style="padding: 30px; margin-bottom: 20px;">
        <h2 class="about-title" style="font-size: 22px; margin-bottom: 20px;">پروفایل کاربری</h2>
        
        <?php if($success_msg): ?>
            <div style="background: #e6f7ec; color: #17693a; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px;"><?= $success_msg ?></div>
        <?php endif; ?>
        <?php if($error_msg): ?>
            <div style="background: #fdecec; color: #a12b2b; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px;"><?= $error_msg ?></div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
            
            <!-- ستون عکس پروفایل -->
            <div style="text-align: center; border-left: 1px solid #eee; padding-left: 20px;">
                <img src="<?= $user_data['profile_image'] ?>" alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--blue-100); margin-bottom: 15px;">
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="file" name="profile_pic" required style="margin-bottom: 10px; font-size: 13px; width: 100%;">
                    <button type="submit" name="upload_image" class="btn btn--orange" style="width: 100%;">آپلود عکس</button>
                </form>
            </div>

            <!-- ستون فرم‌ها -->
            <div>
                <h3 style="font-size: 18px; margin-bottom: 15px; color: var(--blue-900);">اطلاعات شخصی</h3>
                <form method="POST" action="" style="margin-bottom: 30px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="field">
                            <label>نام و نام خانوادگی</label>
                            <input type="text" name="fullname" value="<?= htmlspecialchars($user_data['fullname']) ?>" required>
                        </div>
                        <div class="field">
                            <label>شماره موبایل</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($user_data['phone']) ?>" required dir="ltr">
                        </div>
                        <div class="field">
                            <label>کد ملی (غیرقابل تغییر)</label>
                            <input type="text" value="<?= htmlspecialchars($user_data['national_code']) ?>" disabled dir="ltr">
                        </div>
                        <div class="field">
                            <label>رشته تحصیلی (غیرقابل تغییر)</label>
                            <input type="text" value="<?= htmlspecialchars($user_data['field_of_study'] ?? '-') ?>" disabled>
                        </div>
                    </div>
                    <button type="submit" name="update_info" class="btn btn--blue">ذخیره اطلاعات</button>
                </form>

                <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 30px;">

                <h3 style="font-size: 18px; margin-bottom: 15px; color: var(--blue-900);">تغییر رمز عبور</h3>
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                        <div class="field">
                            <label>رمز فعلی</label>
                            <input type="password" name="current_password" required dir="ltr">
                        </div>
                        <div class="field">
                            <label>رمز جدید</label>
                            <input type="password" name="new_password" required dir="ltr">
                        </div>
                        <div class="field">
                            <label>تکرار رمز جدید</label>
                            <input type="password" name="confirm_password" required dir="ltr">
                        </div>
                    </div>
                    <button type="submit" name="change_password" class="btn btn--orange">تغییر رمز عبور</button>
                </form>
            </div>
        </div>
    </div>

    <!-- بخش دستگاه‌های وارد شده -->
    <div class="section" style="padding: 30px;">
        <h3 class="about-title" style="font-size: 20px; margin-bottom: 20px;">دستگاه‌های وارد شده</h3>
        <p style="font-size: 14px; color: var(--muted); margin-bottom: 20px;">این لیست دستگاه‌هایی است که با حساب شما وارد شده‌اند. اگر دستگاه ناشناسی دیدید، رمز خود را تغییر دهید.</p>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: right;">
                <thead>
                    <tr style="background: var(--blue-100); color: var(--blue-900);">
                        <th style="padding: 12px; border-radius: 0 8px 0 0;">مرورگر / سیستم</th>
                        <th style="padding: 12px;">IP</th>
                        <th style="padding: 12px;">آخرین فعالیت</th>
                        <th style="padding: 12px; border-radius: 8px 0 0 0;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($sessions) > 0): ?>
                        <?php foreach($sessions as $sess): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px; font-size: 13px; color: var(--muted);"><?= htmlspecialchars(substr($sess['user_agent'], 0, 60)) ?>...</td>
                                <td style="padding: 12px; font-size: 13px; color: var(--muted);" dir="ltr"><?= htmlspecialchars($sess['ip_address']) ?></td>
                                <td style="padding: 12px; font-size: 13px; color: var(--muted);"><?= date('Y/m/d H:i', strtotime($sess['last_activity'])) ?></td>
                                <td style="padding: 12px;">
                                    <?php if($sess['session_id'] === session_id()): ?>
                                        <span style="color: #17693a; font-size: 13px; font-weight: bold;">دستگاه فعلی</span>
                                    <?php else: ?>
                                        <a href="logout.php?kill_session=<?= $sess['id'] ?>" class="btn btn--orange" style="padding: 5px 10px; font-size: 12px;">خروج از دستگاه</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align: center; padding: 20px; color: var(--muted);">هیچ دستگاهی ثبت نشده است.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include 'footer_panel.php'; ?>