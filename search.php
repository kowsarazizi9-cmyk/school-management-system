<?php 
include 'header_panel.php'; 
require_once 'db.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
?>

<!-- بنر خوش‌آمدگویی رو برای این صفحه حذف می‌کنیم -->
<div style="padding: 25px 30px;">
    <h2 style="color: #0a2a52; margin-bottom: 20px;">نتایج جستجو برای: "<?= htmlspecialchars($search_query) ?>"</h2>
    
    <div class="panel-box" style="padding: 20px;">
        <p style="color: #888;">(در حال حاضر جستجو در محتوای آموزشی و اطلاعیه‌ها پیاده‌سازی نشده است. این یک صفحه نمونه است.)</p>
    </div>
</div>

<?php include 'footer_panel.php'; ?>