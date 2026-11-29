<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>هنرستان نمونه | خانه</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-font-face.css">
  <style>
      * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Vazirmatn', Tahoma, sans-serif; }
      body { background-color: #f0f4f8; color: #333; overflow-x: hidden; }
      a { text-decoration: none; color: inherit; }
      
      /* ==================== نوار منو ==================== */
      .navbar {
          background: #fff; padding: 15px 5%;
          display: flex; justify-content: space-between; align-items: center;
          box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
      }
      .navbar-logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 800; color: #0d3b66; }
      .navbar-menu { display: flex; gap: 25px; font-size: 14px; font-weight: 600; color: #555; }
      .navbar-menu a:hover { color: #ff6b00; }
      
      .navbar-buttons { display: flex; gap: 15px; position: relative; z-index: 9999; }
      
      .btn-nav { 
          padding: 10px 25px; border-radius: 8px; font-size: 14px; font-weight: 700; 
          cursor: pointer; transition: transform 0.3s, background 0.3s, box-shadow 0.3s; 
          display: inline-block; border: none;
      }
      .btn-login { background: #0d3b66; color: #fff; }
      .btn-login:hover { background: #0a2a52; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(13, 59, 102, 0.3); }
      .btn-register { background: #ff6b00; color: #fff; }
      .btn-register:hover { background: #e65c00; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3); }

      /* ==================== بنر اصلی (اسلایدر) ==================== */
      .hero-slider { position: relative; width: 100%; height: 550px; overflow: hidden; border-radius: 0 0 40px 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); background: #000; }
      
      .slide {
          position: absolute; top: 0; left: 0; width: 100%; height: 100%;
          opacity: 0; transition: opacity 0.8s ease-in-out;
          background-size: cover; background-position: center; background-repeat: no-repeat;
          display: flex; align-items: center; padding: 0 10%; color: #fff;
      }
      .slide.active { opacity: 1; z-index: 1; }
      
      .slide::before {
          content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
          background: linear-gradient(to left, rgba(13, 59, 102, 0.85), rgba(13, 59, 102, 0.2));
          z-index: -1;
      }

      .slide-1 { background-image: url('images/banner1.jpg'); }
      .slide-2 { background-image: url('images/banner2.jpg'); }
      .slide-3 { background-image: url('images/banner3.jpg'); }
      .slide-4 { background-image: url('images/banner4.jpg'); }

      .hero-text { position: relative; z-index: 2; max-width: 600px; }
      .hero-text h1 { font-size: 42px; margin-bottom: 15px; font-weight: 800; line-height: 1.4; }
      .hero-text p { font-size: 18px; opacity: 0.9; line-height: 1.8; }
      .hero-text span.badge { background: #ff6b00; padding: 5px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; }

      .slider-btn {
          position: absolute; top: 50%; transform: translateY(-50%);
          background: rgba(255,255,255,0.2); color: #fff; border: none;
          width: 50px; height: 50px; border-radius: 50%; cursor: pointer;
          font-size: 24px; z-index: 10; transition: 0.3s;
          display: flex; align-items: center; justify-content: center;
      }
      .slider-btn:hover { background: #ff6b00; }
      .slider-btn.prev { right: 20px; }
      .slider-btn.next { left: 20px; }

      .slider-dots { position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); display: flex; gap: 10px; z-index: 10; }
      .slider-dots span { width: 12px; height: 12px; background: rgba(255,255,255,0.5); border-radius: 50%; cursor: pointer; transition: 0.3s; }
      .slider-dots span.active { background: #ff6b00; width: 30px; border-radius: 10px; }

      /* ==================== بخش‌های دیگر ==================== */
      .section-container { padding: 60px 5%; max-width: 1200px; margin: 0 auto; }
      .section-title { text-align: center; font-size: 28px; color: #0d3b66; margin-bottom: 40px; font-weight: 800; }
      
      /* 🌟 تنظیم دقیق کارت‌های رشته‌ها */
      .majors-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
      
      .major-card { 
          background: #fff; 
          border-radius: 20px; 
          overflow: hidden; 
          box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
          text-align: center; 
          transition: transform 0.3s; 
          position: relative; 
          display: flex;
          flex-direction: column;
          height: 300px; 
      }
      .major-card:hover { transform: translateY(-10px); }
      
      /* 🌟 سایز فیکس شده برای عکس‌ها */
      .major-img { 
          width: 100%; 
          height: 100%; 
          object-fit: cover; 
          object-position: center;
          display: block;
          position: absolute;
          top: 0;
          left: 0;
          z-index: 0;
      }
      
      /* یک لایه گرادیانت برای خوانایی متن روی عکس */
      .major-card::after {
          content: '';
          position: absolute;
          bottom: 0; left: 0; width: 100%; height: 50%;
          background: linear-gradient(to top, rgba(255,255,255,1) 10%, rgba(255,255,255,0));
          z-index: 1;
      }

      .major-card h3 { 
          position: absolute;
          bottom: 30px;
          width: 100%;
          text-align: center;
          font-size: 16px; 
          color: #333; 
          font-weight: 800; 
          z-index: 3;
          margin: 0;
      }

      /* افتخارات */
      .features-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 30px; }
      .feature-box { background: #fff; border-radius: 16px; padding: 25px 15px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #f0f0f0; }
      .feature-icon { font-size: 40px; margin-bottom: 15px; }
      .feature-box h4 { font-size: 14px; color: #0d3b66; margin-bottom: 10px; }
      .feature-box .line { width: 50px; height: 4px; background: #eee; margin: 0 auto; border-radius: 2px; }

      /* درباره ما */
      .about-section { display: flex; align-items: center; gap: 40px; margin-top: 60px; }
      .about-image { flex: 1; }
      .about-image img { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
      .about-text { flex: 1; }
      .about-text h2 { font-size: 28px; color: #0d3b66; margin-bottom: 20px; }
      .about-text p { font-size: 15px; color: #666; line-height: 2; margin-bottom: 20px; text-align: justify; }

      /* اخبار */
      .news-section { background: #fff; border-radius: 20px; padding: 40px; margin-top: 60px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
      .news-list { display: flex; flex-direction: column; gap: 15px; }
      .news-card { display: flex; align-items: center; gap: 20px; padding: 20px; border: 1px solid #eee; border-radius: 12px; transition: all 0.3s; background: #f9fafc; }
      .news-card:hover { transform: translateX(-5px); box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-color: #cde0f5; }
      .news-date { flex-shrink: 0; text-align: center; background: #0d3b66; color: #fff; padding: 10px 15px; border-radius: 10px; min-width: 90px; }
      .news-date b { display: block; font-size: 22px; font-weight: 800; line-height: 1.2; }
      .news-date span { font-size: 12px; opacity: 0.8; }
      .news-content { flex: 1; }
      .news-content h3 { font-size: 16px; color: #0d3b66; margin-bottom: 8px; font-weight: 700; }
      .news-content p { font-size: 13px; color: #777; line-height: 1.6; }

      /* ==================== فوتر ==================== */
      .footer { background: #0d3b66; color: #fff; padding: 50px 5% 20px; margin-top: 60px; border-radius: 40px 40px 0 0; }
      .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1.5fr; gap: 40px; max-width: 1200px; margin: 0 auto; }
      .footer-col h4 { font-size: 18px; margin-bottom: 20px; font-weight: 700; }
      .footer-col p { font-size: 13px; color: #b0c4de; line-height: 1.8; }
      .footer-links { list-style: none; }
      .footer-links li { margin-bottom: 10px; }
      .footer-links a { font-size: 13px; color: #b0c4de; transition: 0.3s; }
      .footer-links a:hover { color: #ff6b00; padding-right: 5px; }
      .footer-form input, .footer-form textarea { width: 100%; padding: 10px; border-radius: 8px; border: none; margin-bottom: 10px; font-family: inherit; font-size: 13px; }
      .footer-form button { background: #ff6b00; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
      .footer-bottom { text-align: center; padding-top: 20px; margin-top: 40px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 12px; color: #88a1bd; }

      @media (max-width: 900px) {
          .navbar-menu { display: none; }
          .majors-grid, .features-grid { grid-template-columns: repeat(2, 1fr); }
          .about-section { flex-direction: column; }
          .footer-grid { grid-template-columns: 1fr; }
          .news-card { flex-direction: column; align-items: flex-start; }
          .news-date { width: 100%; }
          .hero-slider { height: 400px; }
          .hero-text h1 { font-size: 28px; }
      }
      @media (max-width: 600px) {
          .majors-grid, .features-grid { grid-template-columns: 1fr; }
      }
  </style>
</head>
<body>

<!-- نوار منو -->
<nav class="navbar">
    <div class="navbar-logo">
        <span>🎓</span> هنرستان نمونه
    </div>
    <div class="navbar-menu">
        <a href="about.php">درباره ما</a>
        <a href="#news">اخبار و اطلاعیه‌ها</a>
        <a href="#contact">تماس با ما</a>
    </div>
    <div class="navbar-buttons">
        <a href="login.php" class="btn-nav btn-login">ورود</a>
        <a href="activation.php" class="btn-nav btn-register">فعال‌سازی حساب</a>
    </div>
</nav>

<!-- بنر اصلی (اسلایدر) -->
<section class="hero-slider">
    
    <!-- اسلاید ۱ -->
    <div class="slide slide-1 active">
        <div class="hero-text">
            <span class="badge">رشته طراحی و دوخت</span>
            <h1 style="margin-top: 15px;">خلاقیت را با سوزن و نخ زندگی کن</h1>
            <p>آموزش حرفه‌ای طراحی لباس، الگوسازی و دوخت با مجهزترین کارگاه‌های هنرستان.</p>
        </div>
    </div>
    
    <!-- اسلاید ۲ -->
    <div class="slide slide-2">
        <div class="hero-text">
            <span class="badge">رشته گرافیک رایانه</span>
            <h1 style="margin-top: 15px;">دنیای رنگ‌ها و ایده‌های خلاقانه</h1>
            <p>طراحی گرافیک، تصویرسازی و تسلط بر نرم‌افزارهای حرفه‌ای برای خلق آثار هنری.</p>
        </div>
    </div>
    
    <!-- اسلاید ۳ -->
    <div class="slide slide-3">
        <div class="hero-text">
            <span class="badge">رشته شبکه و نرم‌افزار</span>
            <h1 style="margin-top: 15px;">ساختن آینده با کدنویسی</h1>
            <p>برنامه‌نویسی، مدیریت شبکه و مهارت‌های فناوری اطلاعات برای ورود به بازار کار مدرن.</p>
        </div>
    </div>
    
    <!-- اسلاید ۴ -->
    <div class="slide slide-4">
        <div class="hero-text">
            <span class="badge">رشته تربیت کودک</span>
            <h1 style="margin-top: 15px;">پرورش نسل آینده با دانش و مهربانی</h1>
            <p>آموزش اصول تربیتی، روانشناسی کودک و مراقبت حرفه‌ای برای همراهی با کودکان.</p>
        </div>
    </div>

    <!-- دکمه‌های کنترل -->
    <button class="slider-btn prev" onclick="changeSlide(-1)">&#10095;</button>
    <button class="slider-btn next" onclick="changeSlide(1)">&#10094;</button>

    <!-- نقاط -->
    <div class="slider-dots">
        <span class="active" onclick="goToSlide(0)"></span>
        <span onclick="goToSlide(1)"></span>
        <span onclick="goToSlide(2)"></span>
        <span onclick="goToSlide(3)"></span>
    </div>
</section>

<!-- رشته‌های تحصیلی -->
<section class="section-container">
    <h2 class="section-title">رشته‌های تحصیلی هنرستان</h2>
    <div class="majors-grid">
        <!-- 🌟 دایره ها و آیکون ها حذف شدند -->
        <div class="major-card">
            <img src="images/major-sewing.jpg" alt="طراحی دوخت" class="major-img">
            <h3>طراحی و دوخت</h3>
        </div>
        <div class="major-card">
            <img src="images/major-graphic.jpg" alt="گرافیک" class="major-img">
            <h3>گرافیک رایانه</h3>
        </div>
        <div class="major-card">
            <img src="images/major-network.jpg" alt="شبکه" class="major-img">
            <h3>شبکه و نرم‌افزار</h3>
        </div>
        <div class="major-card">
            <img src="images/major-child.jpg" alt="تربیت کودک" class="major-img">
            <h3>تربیت کودک</h3>
        </div>
    </div>
</section>

<!-- افتخارات -->
<section class="section-container" style="padding-top: 0;">
    <div class="features-grid">
        <div class="feature-box"><div class="feature-icon">🏆</div><h4>افتخارات کشوری</h4><div class="line"></div></div>
        <div class="feature-box"><div class="feature-icon">📜</div><h4>مدارک معتبر</h4><div class="line"></div></div>
        <div class="feature-box"><div class="feature-icon">🛡️</div><h4>محیط امن</h4><div class="line"></div></div>
        <div class="feature-box"><div class="feature-icon">🎧</div><h4>پشتیبانی آموزشی</h4><div class="line"></div></div>
    </div>
</section>

<!-- درباره ما (خلاصه) -->
<section class="section-container" id="about">
    <div class="about-section">
        <div class="about-image">
            <img src="images/school-building.jpg" alt="ساختمان هنرستان">
        </div>
        <div class="about-text">
            <h2>درباره هنرستان ما</h2>
            <p>هنرستان نمونه با محیطی امن، پویا و کادری مجرب، بستری مناسب برای شکوفایی استعدادهای دختران در زمینه‌های فنی و هنری فراهم کرده است.</p>
            <p>ما با مجهزترین کارگاه‌های طراحی دوخت، سایت‌های کامپیوتر پیشرفته و محیط‌های آموزشی استاندارد، مسیر یادگیری را برای دانش‌آموزان هموار کرده‌ایم.</p>
            <a href="about.php" class="btn-nav btn-login" style="margin-top: 10px;">بیشتر بدانید</a>
        </div>
    </div>
</section>

<!-- اخبار و اطلاعیه‌ها -->
<section class="section-container" id="news" style="padding-top: 0;">
    <div class="news-section">
        <h2 class="section-title" style="margin-bottom: 30px;">اخبار و اطلاعیه‌های مدرسه</h2>
        
        <div class="news-list">
            <div class="news-card">
                <div class="news-date"><b>۱۵</b><span>آبان ۱۴۰۳</span></div>
                <div class="news-content">
                    <h3>آغاز ثبت‌نام کلاس‌های تقویتی و فوق برنامه</h3>
                    <p>به اطلاع دانش‌آموزان عزیز می‌رساند کلاس‌های تقویتی درس ریاضی از هفته آینده در محل هنرستان برگزار می‌شود.</p>
                </div>
            </div>
            <div class="news-card">
                <div class="news-date"><b>۱۰</b><span>آبان ۱۴۰۳</span></div>
                <div class="news-content">
                    <h3>افتخارآفرینی دانش‌آموزان گرافیک در مسابقات استانی</h3>
                    <p>دانش‌آموزان رشته گرافیک رایانه موفق به کسب مقام اول در مسابقات استانی شدند.</p>
                </div>
            </div>
            <div class="news-card">
                <div class="news-date"><b>۵</b><span>آبان ۱۴۰۳</span></div>
                <div class="news-content">
                    <h3>اطلاعیه مهم درباره تغییر ساعات کاری مدرسه</h3>
                    <p>از تاریخ ۱۰ آبان، ساعات کاری مدرسه در روزهای چهارشنبه تا ساعت ۱۳ خواهد بود.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- فوتر -->
<footer class="footer" id="contact">
    <div class="footer-grid">
        <div class="footer-col">
            <h4>هنرستان نمونه</h4>
            <p>آموزش هوشمند، ارزیابی دقیق، آینده روشن.</p>
        </div>
        <div class="footer-col">
            <h4>لینک‌های مهم</h4>
            <ul class="footer-links">
                <li><a href="index.php">صفحه اصلی</a></li>
                <li><a href="about.php">درباره ما</a></li>
                <li><a href="login.php">ورود به سامانه</a></li>
                <li><a href="activation.php">فعال‌سازی حساب</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>پیشنهادات و انتقادات</h4>
            <form class="footer-form">
                <input type="text" placeholder="نام و نام خانوادگی">
                <textarea rows="2" placeholder="پیام شما..."></textarea>
                <button type="button">ارسال پیام</button>
            </form>
        </div>
    </div>
    <div class="footer-bottom">
        © تمامی حقوق مادی و معنوی این سایت متعلق به هنرستان نمونه است.
    </div>
</footer>

<!-- اسکریپت اسلایدر -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dots span');

    function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }

    function changeSlide(direction) {
        currentSlide += direction;
        if (currentSlide >= slides.length) currentSlide = 0;
        if (currentSlide < 0) currentSlide = slides.length - 1;
        showSlide(currentSlide);
    }

    function goToSlide(index) {
        currentSlide = index;
        showSlide(currentSlide);
    }

    // تغییر خودکار هر ۵ ثانیه
    setInterval(() => {
        changeSlide(1);
    }, 5000);
</script>

</body>
</html>