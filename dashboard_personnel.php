<?php include 'header_panel.php'; ?>

<main>
    <div class="welcome-banner" style="background: linear-gradient(135deg, var(--blue-800), var(--blue-600));">
        <div>
            <h1>سلام <?= $_SESSION['fullname'] ?> عزیز! 👋</h1>
            <p>به پنل مدیریت پرسنل خوش آمدید. امروز چه کاری انجام می‌دهیم؟</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card stat-card--orange">
            <div class="stat-icon">📚</div>
            <div class="stat-info">
                <h3>آزمون‌های فعال</h3>
                <p>۳ آزمون</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✍️</div>
            <div class="stat-info">
                <h3>سوالات بانک</h3>
                <p>۱۲۰ سوال</p>
            </div>
        </div>
        <div class="stat-card stat-card--green">
            <div class="stat-icon">👩‍🎓</div>
            <div class="stat-info">
                <h3>دانش‌آموزان</h3>
                <p>۴۵ نفر</p>
            </div>
        </div>
    </div>

    <div class="section" style="padding: 30px;">
        <h3 class="about-title" style="font-size: 20px; margin-bottom: 20px;">عملیات سریع</h3>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="#" class="btn btn--orange btn--lg">ساخت آزمون جدید</a>
            <a href="#" class="btn btn--blue btn--lg">افزودن سوال به بانک</a>
        </div>
    </div>
</main>

<?php include 'footer_panel.php'; ?>