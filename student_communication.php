<?php 
include 'header_panel.php'; 
require_once 'db.php';

$student_id = $_SESSION['user_id'];
$student_class = $_SESSION['field_of_study'] ?? 'عمومی'; // اگر رشته نبود، عمومی در نظر بگیر
$success_msg = '';

// ثبت پرسش جدید
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_question'])) {
    $question = trim($_POST['question']);
    if (!empty($question)) {
        $stmt = $pdo->prepare("INSERT INTO messages (student_id, question) VALUES (?, ?)");
        if ($stmt->execute([$student_id, $question])) {
            $success_msg = "پرسش شما با موفقیت ثبت شد و پس از پاسخ معلم در همین صفحه نمایش داده می‌شود.";
        }
    }
}

// گرفتن اطلاعیه‌ها (عمومی و مخصوص رشته خود دانش‌آموز)
$stmt_ann = $pdo->prepare("SELECT * FROM announcements WHERE type = 'public' OR (type = 'class' AND target_class = ?) ORDER BY created_at DESC");
$stmt_ann->execute([$student_class]);
$announcements = $stmt_ann->fetchAll();

// گرفتن پرسش‌های دانش‌آموز
$stmt_msg = $pdo->prepare("SELECT * FROM messages WHERE student_id = ? ORDER BY created_at DESC");
$stmt_msg->execute([$student_id]);
$messages = $stmt_msg->fetchAll();
?>

<main>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        
        <!-- بخش اطلاعیه‌ها -->
        <div class="section" style="padding: 30px;">
            <h2 class="about-title" style="font-size: 20px; margin-bottom: 20px;">اطلاعیه‌ها</h2>
            
            <?php if(count($announcements) > 0): ?>
                <?php foreach($announcements as $ann): ?>
                    <div style="background: #f8faff; border-right: 4px solid var(--orange-500); padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <h4 style="color: var(--blue-900); margin-bottom: 5px;"><?= htmlspecialchars($ann['title']) ?></h4>
                        <p style="font-size: 14px; color: var(--text);"><?= nl2br(htmlspecialchars($ann['content'])) ?></p>
                        <small style="color: var(--muted); display: block; margin-top: 10px;">تاریخ: <?= date('Y/m/d', strtotime($ann['created_at'])) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: var(--muted);">اطلاعیه‌ای وجود ندارد.</p>
            <?php endif; ?>
        </div>

        <!-- بخش پرسش و پاسخ -->
        <div class="section" style="padding: 30px;">
            <h2 class="about-title" style="font-size: 20px; margin-bottom: 20px;">پرسش از معلم</h2>
            
            <?php if($success_msg): ?>
                <div style="background: #e6f7ec; color: #17693a; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?= $success_msg ?></div>
            <?php endif; ?>

            <form method="POST" action="" style="margin-bottom: 30px;">
                <div class="field">
                    <textarea name="question" rows="3" placeholder="سوال خود را اینجا بنویسید..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px; font-family: inherit;"></textarea>
                </div>
                <button type="submit" name="submit_question" class="btn btn--orange">ارسال پرسش</button>
            </form>

            <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">

            <?php if(count($messages) > 0): ?>
                <?php foreach($messages as $msg): ?>
                    <div style="margin-bottom: 15px;">
                        <div style="background: var(--blue-100); padding: 12px; border-radius: 8px 8px 0 0;">
                            <strong>شما پرسیدید:</strong> <?= htmlspecialchars($msg['question']) ?>
                        </div>
                        <?php if($msg['answer']): ?>
                            <div style="background: #f9f9f9; padding: 12px; border-radius: 0 0 8px 8px; border: 1px solid #eee;">
                                <strong style="color: var(--orange-600);">پاسخ معلم:</strong> <?= htmlspecialchars($msg['answer']) ?>
                            </div>
                        <?php else: ?>
                            <div style="background: #fff3cd; color: #856404; padding: 10px; font-size: 13px; border-radius: 0 0 8px 8px;">
                                در انتظار پاسخ معلم...
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php include 'footer_panel.php'; ?>