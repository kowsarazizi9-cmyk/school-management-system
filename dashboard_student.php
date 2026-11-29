<?php include 'header_panel.php'; ?>

<main>
    <!-- بنر خوش آمدگویی -->
    <div class="welcome-banner">
        <div>
            <h2>به سامانه آموزشی خوش آمدید!</h2>
            <p>با تلاش و یادگیری، به آینده‌ای روشن قدم بگذارید...</p>
        </div>
        <div class="banner-icon">🎓</div>
    </div>

    <!-- کارت‌های آماری -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue-bg">✅</div>
            <div class="stat-info"><h3>آزمون‌های شرکت‌کرده</h3><p>۸</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue-bg">📊</div>
            <div class="stat-info"><h3>میانگین نمرات</h3><p>۱۸.۷۵</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange-bg">📅</div>
            <div class="stat-info"><h3>آزمون‌های پیش‌رو</h3><p>۱</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange-bg">📜</div>
            <div class="stat-info"><h3>گواهی‌های دریافتی</h3><p>۲</p></div>
        </div>
    </div>

    <!-- شبکه اصلی (نمودار و اطلاعیه‌ها) -->
    <div class="dashboard-grid">
        
        <!-- ستون ۱: نمودار عملکرد -->
        <div class="panel-box">
            <h3 class="panel-title">نمودار عملکرد تحصیلی <span>مشاهده همه</span></h3>
            <div class="chart-container">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        <!-- ستون ۲: اطلاعیه‌های جدید -->
        <div class="panel-box">
            <h3 class="panel-title">اطلاعیه‌های جدید</h3>
            
            <div class="notice-item">
                <div class="notice-icon" style="background: #fff0e3; color: #ff6b00;">📢</div>
                <div class="notice-content">
                    <h4>برگزاری آزمون ریاضی</h4>
                    <p>در تاریخ ۲۵ آبان - ۱۴۰۳/۰۸/۲۰</p>
                </div>
            </div>
            <div class="notice-item">
                <div class="notice-icon" style="background: #e8f1fd; color: #1e6fd9;">ℹ️</div>
                <div class="notice-content">
                    <h4>تمدید مهلت ثبت‌نام</h4>
                    <p>در تاریخ ۲۸ آبان - ۱۴۰۳/۰۸/۲۲</p>
                </div>
            </div>
            <div class="notice-item">
                <div class="notice-icon" style="background: #e6f7ec; color: #17693a;">🏆</div>
                <div class="notice-content">
                    <h4>موفقیت شما در آزمون اخیر</h4>
                    <p>تبریک می‌گوییم!</p>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
    // رسم نمودار
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(30, 111, 217, 0.2)');
    gradient.addColorStop(1, 'rgba(30, 111, 217, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['ریاضی', 'فیزیک', 'شیمی', 'ادبیات', 'زبان'],
            datasets: [{
                label: 'نمره',
                data: [18, 15, 17, 19, 20],
                borderColor: '#1e6fd9',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#1e6fd9',
                pointBorderWidth: 2,
                pointRadius: 5,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, max: 20, grid: { color: '#f0f0f0' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<?php include 'footer_panel.php'; ?>