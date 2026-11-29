<?php 
include 'header_panel.php'; 
require_once 'db.php';

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// --- آپلود عکس پروفایل ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_image'])) {
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_size = $_FILES['profile_pic']['size'];
        
        if (!in_array($ext, $allowed)) {
            $error_msg = "فرمت عکس مجاز نیست. (فقط jpg, png)";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error_msg = "حجم عکس نباید بیشتر از ۲ مگابایت باشد.";
        } else {
            $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $upload_dir = 'images/profiles/';
            
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            
            $dest_path = $upload_dir . $new_filename;
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $dest_path)) {
                $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                $stmt->execute([$dest_path, $user_id]);
                $success_msg = "عکس پروفایل با موفقیت تغییر کرد.";
            } else { $error_msg = "خطا در آپلود عکس."; }
        }
    }
}

// --- ویرایش شماره موبایل ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_info'])) {
    $phone = trim($_POST['phone']);
    
    $stmt = $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?");
    if ($stmt->execute([$phone, $user_id])) {
        $success_msg = "شماره موبایل با موفقیت بروزرسانی شد.";
    } else { $error_msg = "خطا در بروزرسانی اطلاعات."; }
}

// گرفتن اطلاعات کاربر
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

// گرفتن دستگاه‌های وارد شده
$stmt_sessions = $pdo->prepare("SELECT * FROM user_sessions WHERE user_id = ? ORDER BY last_activity DESC");
$stmt_sessions->execute([$user_id]);
$sessions = $stmt_sessions->fetchAll();
?>

<!-- استایل اختصاصی برای دکمه های این صفحه -->
<style>
    .custom-btn {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 8px;
        font-family: 'Vazirmatn', Tahoma, sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-align: center;
    }
    .custom-btn:hover {
        transform: translateY(-2px);
    }
    .btn-save {
        background-color: #0d3b66; /* سرمه ای */
        color: #fff;
    }
    .btn-save:hover {
        background-color: #0a2a52;
        box-shadow: 0 5px 15px rgba(13, 59, 102, 0.3);
    }
    .btn-upload {
        background-color: #ff6b00; /* نارنجی */
        color: #fff;
        width: 100%;
    }
    .btn-upload:hover {
        background-color: #e65c00;
        box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
    }
    .file-input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px dashed #ccc;
        border-radius: 8px;
        background: #f9fafc;
        font-family: inherit;
        font-size: 12px;
    }
</style>

<!-- بنر حذف شد -->
<div style="padding: 30px 30px 0 30px;">
    <h2 style="color: var(--primary-dark); font-size: 22px; font-weight: 800; margin-bottom: 20px;">تنظیمات حساب کاربری</h2>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 2fr; padding-top: 20px;">
    
    <!-- ستون عکس پروفایل -->
    <div class="panel-box" style="text-align: center; padding: 30px;">
        <h3 class="panel-title" style="justify-content: center; border: none; padding-bottom: 0;">عکس پروفایل</h3>
        
        <img src="<?= $user_data['profile_image'] ?>" alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--light-blue); margin: 20px auto 10px; display: block;">
        
        <p style="font-size: 12px; color: #888; margin-bottom: 20px; line-height: 1.6;">
            لطفاً از عکس پرسنلی و مناسب استفاده کنید.<br>
            (حداکثر حجم: ۲ مگابایت - فرمت: JPG یا PNG)
        </p>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="file" name="profile_pic" required class="file-input">
            <button type="submit" name="upload_image" class="custom-btn btn-upload">آپلود عکس</button>
        </form>
    </div>

    <!-- ستون اطلاعات کاربری -->
    <div class="panel-box">
        <h3 class="panel-title">اطلاعات شخصی</h3>
        <div class="panel-body">
            
            <?php if($success_msg): ?>
                <div style="background: #e6f7ec; color: #17693a; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-right: 4px solid #17693a;"><?= $success_msg ?></div>
            <?php endif; ?>
            <?php if($error_msg): ?>
                <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-right: 4px solid #c62828;"><?= $error_msg ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    
                    <!-- نام و نام خانوادگی -->
                    <div>
                        <label style="font-size: 13px; color: #666; margin-bottom: 8px; display: block; font-weight: 600;">نام و نام خانوادگی</label>
                        <input type="text" value="<?= htmlspecialchars($user_data['fullname']) ?>" disabled style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #f4f7f9; color: #888; font-family: inherit;">
                    </div>

                    <!-- کد ملی -->
                    <div>
                        <label style="font-size: 13px; color: #666; margin-bottom: 8px; display: block; font-weight: 600;">کد ملی</label>
                        <input type="text" value="<?= htmlspecialchars($user_data['national_code']) ?>" disabled style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #f4f7f9; color: #888; font-family: inherit;">
                    </div>

                    <!-- رشته تحصیلی -->
                    <div>
                        <label style="font-size: 13px; color: #666; margin-bottom: 8px; display: block; font-weight: 600;">رشته تحصیلی</label>
                        <input type="text" value="<?= htmlspecialchars($user_data['field_of_study'] ?? '-') ?>" disabled style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #f4f7f9; color: #888; font-family: inherit;">
                    </div>

                    <!-- شماره موبایل -->
                    <div>
                        <label style="font-size: 13px; color: #0d3b66; margin-bottom: 8px; display: block; font-weight: 800;">شماره موبایل</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($user_data['phone']) ?>" required dir="ltr" style="width: 100%; padding: 12px; border: 1px solid #0d3b66; border-radius: 8px; outline: none; font-family: inherit; background: #fff;">
                    </div>

                </div>
                
                <button type="submit" name="update_info" class="custom-btn btn-save">ذخیره شماره موبایل</button>
            </form>
        </div>
    </div>

    <!-- ستون دستگاه‌های وارد شده -->
    <div class="panel-box" style="grid-column: 1 / -1;">
        <h3 class="panel-title">دستگاه‌های وارد شده</h3>
        <div class="panel-body">
            <p style="font-size: 13px; color: #777; margin-bottom: 20px;">این لیست دستگاه‌هایی است که با حساب شما وارد شده‌اند. اگر دستگاه ناشناسی دیدید، رمز خود را از صفحه ورود تغییر دهید.</p>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: right; font-family: inherit;">
                    <thead>
                        <tr style="background: #f4f7f9; color: var(--primary-dark); font-size: 13px;">
                            <th style="padding: 15px; border-bottom: 1px solid #ddd;">مرورگر / سیستم</th>
                            <th style="padding: 15px; border-bottom: 1px solid #ddd;">IP</th>
                            <th style="padding: 15px; border-bottom: 1px solid #ddd;">آخرین فعالیت</th>
                            <th style="padding: 15px; border-bottom: 1px solid #ddd;">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($sessions) > 0): ?>
                            <?php foreach($sessions as $sess): ?>
                                <tr style="border-bottom: 1px solid #eee; font-size: 13px;">
                                    <td style="padding: 15px; color: #555;"><?= htmlspecialchars(substr($sess['user_agent'], 0, 50)) ?>...</td>
                                    <td style="padding: 15px; color: #555;" dir="ltr"><?= htmlspecialchars($sess['ip_address']) ?></td>
                                    <td style="padding: 15px; color: #555;"><?= date('Y/m/d H:i', strtotime($sess['last_activity'])) ?></td>
                                    <td style="padding: 15px;">
                                        <?php if($sess['session_id'] === session_id()): ?>
                                            <span class="badge badge-green" style="font-size: 11px;">دستگاه فعلی</span>
                                        <?php else: ?>
                                            <a href="logout.php?kill_session=<?= $sess['id'] ?>" class="badge badge-orange" style="text-decoration: none; font-size: 11px;">خروج از دستگاه</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align: center; padding: 20px; color: #888;">هیچ دستگاهی ثبت نشده است.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include 'footer_panel.php'; ?>