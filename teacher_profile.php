<?php 
include 'header_panel.php'; 
require_once 'db.php';

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';
$is_edit_mode = false;

// بررسی دکمه‌ها
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['edit_mode'])) {
        $is_edit_mode = true;
    }
    
    if (isset($_POST['save_info'])) {
        $personnel_code = trim($_POST['personnel_code'] ?? '');
        $field_of_study = trim($_POST['field_of_study'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        $stmt = $pdo->prepare("UPDATE users SET personnel_code = ?, field_of_study = ?, phone = ? WHERE id = ?");
        if ($stmt->execute([$personnel_code, $field_of_study, $phone, $user_id])) {
            $success_msg = "اطلاعات با موفقیت ذخیره شد.";
            $is_edit_mode = false;
        } else {
            $error_msg = "خطا در ذخیره اطلاعات.";
            $is_edit_mode = true;
        }
    }

    // آپلود عکس (محدودیت ۵ مگابایت)
    if (isset($_POST['upload_image']) && isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $_FILES['profile_pic']['size'] <= 5 * 1024 * 1024) {
            $new_filename = 'teacher_' . $user_id . '_' . time() . '.' . $ext;
            $upload_dir = 'images/profiles/';
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            $dest_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $dest_path)) {
                $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                $stmt->execute([$dest_path, $user_id]);
                $success_msg = "عکس پروفایل با موفقیت تغییر کرد.";
            } else { $error_msg = "خطا در آپلود عکس."; }
        } else { $error_msg = "فرمت مجاز نیست یا حجم بیشتر از ۵ مگابایت است."; }
    }
}

// گرفتن اطلاعات کاربر
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

// بررسی خالی بودن فیلدها برای هدایت به حالت ویرایش
if (empty($user_data['personnel_code']) || empty($user_data['field_of_study'])) {
    $is_edit_mode = true; // اگر فیلدها خالی باشند، خودکار برو به حالت ویرایش
}

// گرفتن دستگاه‌ها
$stmt_sessions = $pdo->prepare("SELECT * FROM user_sessions WHERE user_id = ? ORDER BY last_activity DESC");
$stmt_sessions->execute([$user_id]);
$sessions = $stmt_sessions->fetchAll();
?>

<style>
    .custom-btn { padding: 10px 25px; border-radius: 8px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.3s; border: none; }
    .btn-edit { background: #e8f1fd; color: #0d3b66; border: 1px solid #0d3b66; }
    .btn-edit:hover { background: #0d3b66; color: #fff; }
    .btn-save { background: #0d3b66; color: #fff; }
    .btn-save:hover { background: #0a2a52; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13, 59, 102, 0.3); }
    .btn-cancel { background: #f4f7f9; color: #666; border: 1px solid #ddd; }
    .btn-upload { background: #ff6b00; color: #fff; width: 100%; margin-top: 10px; }
    .btn-upload:hover { background: #e65c00; transform: translateY(-2px); }
    
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .info-label { font-size: 13px; color: #666; margin-bottom: 8px; display: block; font-weight: 600; }
    .info-value { width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #f4f7f9; color: #333; font-family: inherit; font-size: 14px; }
    .info-value.edit-mode { border: 1px solid #0d3b66; background: #fff; outline: none; }
</style>

<div style="padding: 30px 30px 0 30px; display: flex; justify-content: space-between; align-items: center;">
    <h2 style="color: var(--primary-dark); font-size: 22px; font-weight: 800;">پروفایل معلم</h2>
    <?php if(!$is_edit_mode): ?>
        <form method="POST" action="" style="margin: 0;">
            <button type="submit" name="edit_mode" class="custom-btn btn-edit">✏️ ویرایش اطلاعات</button>
        </form>
    <?php endif; ?>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 2.5fr; padding-top: 20px;">
    
    <!-- ستون عکس پروفایل -->
    <div class="panel-box" style="text-align: center; padding: 30px;">
        <h3 class="panel-title" style="justify-content: center; border: none; padding-bottom: 0;">عکس پروفایل</h3>
        
        <img src="<?= !empty($user_data['profile_image']) ? $user_data['profile_image'] : 'images/default-avatar.png' ?>" alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--light-blue); margin: 20px auto 10px; display: block;">

        <form method="POST" action="" enctype="multipart/form-data">
            <input type="file" name="profile_pic" required style="margin-bottom: 10px; font-size: 12px; width: 100%; border: 1px dashed #ccc; padding: 10px; border-radius: 8px;">
            <button type="submit" name="upload_image" class="custom-btn btn-upload">آپلود عکس جدید</button>
        </form>
        <p style="font-size: 11px; color: #888; margin-top: 15px;">(حداکثر ۵ مگابایت - JPG یا PNG)</p>
    </div>

    <!-- ستون اطلاعات -->
    <div class="panel-box">
        <h3 class="panel-title">اطلاعات شخصی و شغلی</h3>
        <div class="panel-body">
            
            <?php if($success_msg): ?>
                <div style="background: #e6f7ec; color: #17693a; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-right: 4px solid #17693a;"><?= $success_msg ?></div>
            <?php endif; ?>
            <?php if($error_msg): ?>
                <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-right: 4px solid #c62828;"><?= $error_msg ?></div>
            <?php endif; ?>

            <?php if($is_edit_mode && empty($user_data['personnel_code'])): ?>
                <div style="background: #fff3cd; color: #856404; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-right: 4px solid #ffc107;">
                    لطفاً جهت تکمیل احراز هویت، اطلاعات خالی خود را پر کنید.
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="info-grid">
                    
                    <!-- نام (غیرقابل تغییر) -->
                    <div>
                        <label class="info-label">نام و نام خانوادگی</label>
                        <input type="text" value="<?= htmlspecialchars($user_data['fullname'] ?? '') ?>" disabled class="info-value">
                    </div>

                    <!-- کد ملی (غیرقابل تغییر) -->
                    <div>
                        <label class="info-label">کد ملی</label>
                        <input type="text" value="<?= htmlspecialchars($user_data['national_code'] ?? '') ?>" disabled class="info-value">
                    </div>

                    <!-- کد پرسنلی (قابل ویرایش) -->
                    <div>
                        <label class="info-label">کد پرسنلی</label>
                        <input type="text" name="personnel_code" value="<?= htmlspecialchars($user_data['personnel_code'] ?? '') ?>" 
                               class="info-value <?= $is_edit_mode ? 'edit-mode' : '' ?>" 
                               placeholder="<?= empty($user_data['personnel_code']) ? 'وارد کنید...' : '' ?>"
                               <?= $is_edit_mode ? '' : 'disabled' ?>>
                    </div>

                    <!-- رشته تحصیلی (قابل ویرایش) -->
                    <div>
                        <label class="info-label">رشته تحصیلی</label>
                        <input type="text" name="field_of_study" value="<?= htmlspecialchars($user_data['field_of_study'] ?? '') ?>" 
                               class="info-value <?= $is_edit_mode ? 'edit-mode' : '' ?>" 
                               placeholder="<?= empty($user_data['field_of_study']) ? 'وارد کنید...' : '' ?>"
                               <?= $is_edit_mode ? '' : 'disabled' ?>>
                    </div>

                    <!-- شماره تماس (قابل ویرایش) -->
                    <div>
                        <label class="info-label">شماره تماس</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($user_data['phone'] ?? '') ?>" dir="ltr"
                               class="info-value <?= $is_edit_mode ? 'edit-mode' : '' ?>" 
                               placeholder="<?= empty($user_data['phone']) ? 'وارد کنید...' : '' ?>"
                               <?= $is_edit_mode ? '' : 'disabled' ?>>
                    </div>

                    <!-- دروس تدریس شده توسط مدیر (غیرقابل ویرایش) -->
                    <div style="grid-column: 1 / -1;">
                        <label class="info-label">دروسی که در این مدرسه تدریس می‌کنید (توسط مدیر تعیین می‌شود)</label>
                        <input type="text" value="<?= htmlspecialchars($user_data['general_subjects'] ?? 'هنوز تعیین نشده') ?>" disabled class="info-value" style="background: #eef5fc;">
                    </div>

                </div>
                
                <?php if($is_edit_mode): ?>
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="submit" name="save_info" class="custom-btn btn-save">ذخیره اطلاعات</button>
                        <button type="button" onclick="window.location.href='teacher_profile.php'" class="custom-btn btn-cancel">انصراف</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- دستگاه‌ها -->
    <div class="panel-box" style="grid-column: 1 / -1;">
        <h3 class="panel-title">دستگاه‌های وارد شده</h3>
        <div class="panel-body">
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
                                            <span style="background: #e6f7ec; color: #17693a; padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: bold;">دستگاه فعلی</span>
                                        <?php else: ?>
                                            <a href="logout.php?kill_session=<?= $sess['id'] ?>" style="background: #ffebee; color: #c62828; padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: bold; text-decoration: none;">خروج</a>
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