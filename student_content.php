<?php 
include 'header_panel.php'; 
require_once 'db.php';

// گرفتن فایل‌های آموزشی از دیتابیس
$stmt = $pdo->query("SELECT * FROM educational_contents ORDER BY created_at DESC");
$contents = $stmt->fetchAll();
?>

<main>
    <div class="section" style="padding: 30px;">
        <h2 class="about-title" style="font-size: 22px; margin-bottom: 20px;">محتوای آموزشی</h2>
        <p style="color: var(--muted); margin-bottom: 30px;">در این بخش می‌توانید فایل‌های آموزشی که معلمان به اشتراک گذاشته‌اند را مشاهده و دانلود کنید.</p>

        <?php if(count($contents) > 0): ?>
            <div class="news-list">
                <?php foreach($contents as $item): ?>
                    <div class="news-wide" style="padding: 15px; border: 1px solid #e6eef9; margin-bottom: 15px;">
                        <div class="news-wide__body" style="padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                            <div>
                                <span style="background: var(--blue-100); color: var(--blue-800); padding: 3px 10px; border-radius: 5px; font-size: 12px; margin-bottom: 10px; display: inline-block;">درس: <?= htmlspecialchars($item['subject']) ?></span>
                                <h4 class="news-wide__title" style="font-size: 18px;"><?= htmlspecialchars($item['title']) ?></h4>
                                <p class="news-wide__text" style="margin-top: 5px;"><?= htmlspecialchars($item['description']) ?></p>
                            </div>
                            <div>
                                <!-- لینک دانلود -->
                                <a href="<?= htmlspecialchars($item['file_path']) ?>" download class="btn btn--orange">دانلود فایل</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background: #f9f9f9; border-radius: 12px;">
                <p style="color: var(--muted);">هنوز هیچ فایل آموزشی توسط معلمان آپلود نشده است.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer_panel.php'; ?>