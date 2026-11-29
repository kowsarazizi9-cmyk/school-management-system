<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>درباره ما | هنرستان نمونه</title>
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
      .navbar-menu a.active { color: #ff6b00; border-bottom: 2px solid #ff6b00; padding-bottom: 5px; }
      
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

      /* ==================== هدر صفحه ==================== */
      .page-header {
          background: linear-gradient(to left, rgba(13, 59, 102, 0.9), rgba(13, 59, 102, 0.7)), url('images/hero-bg.jpg');
          background-size: cover; background-position: center;
          padding: 80px 5%; text-align: center; color: #fff;
          border-radius: 0 0 40px 40px;
          margin-bottom: 50px;
      }
      .page-header h1 { font-size: 36px; font-weight: 800; margin-bottom: 15px; }
      .page-header p { font-size: 16px; opacity: 0.9; max-width: 600px; margin: 0 auto; }

      /* ==================== محتوای اصلی ==================== */
      .container { max-width: 1200px; margin: 0 auto; padding: 0 5%; }
      
      .intro-section { 
          display: flex; align-items: center; gap: 40px; 
          background: #fff; padding: 40px; border-radius: 20px; 
          box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-bottom: 50px;
      }
      .intro-text { flex: 1; }
      .intro-text h2 { font-size: 26px; color: #0d3b66; margin-bottom: 20px; }
      .intro-text p { font-size: 15px; color: #666; line-height: 2; margin-bottom: 15px; text-align: justify; }
      
      .intro-image { flex: 1; }
      .intro-image img { width: 100%; border-radius: 16px; object-fit: cover; height: 350px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }

      /* ==================== گالری تصاویر (جایگاه عکس‌ها) ==================== */
      .gallery-section { margin-bottom: 60px; }
      .gallery-title { text-align: center; font-size: 24px; color: #0d3b66; margin-bottom: 30px; font-weight: 800; }
      
      .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
      
      /* استایل برای جایگاه عکس‌ها */
      .gallery-item {
          position: relative;
          border-radius: 16px;
          overflow: hidden;
          box-shadow: 0 5px 15px rgba(0,0,0,0.05);
          height: 250px;
          background: #e9ecef; /* رنگ پیش‌فرض تا زمانی که عکس گذاشته شود */
          display: flex; align-items: center; justify-content: center;
          transition: transform 0.3s;
      }
      .gallery-item:hover { transform: scale(1.02); }
      
      /* استایل برای عکسی که بعداً اضافه می‌شود */
      .gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
      
      /* آیکون و متن موقت برای جایگاه عکس */
      .gallery-placeholder { text-align: center; color: #999; }
      .gallery-placeholder span { font-size: 40px; display: block; margin-bottom: 10px; }

      /* ==================== بخش آمار و افتخارات ==================== */
      .stats-section { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 60px; }
      .stat-box { 
          background: #fff; border-radius: 16px; padding: 30px 20px; 
          text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
          border-bottom: 4px solid #0d3b66;
      }
      .stat-box h3 { font-size: 32px; color: #ff6b00; font-weight: 800; margin-bottom: 10px; }
      .stat-box p { font-size: 14px; color: #555; font-weight: 600; }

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
          .intro-section { flex-direction: column; }
          .gallery-grid { grid-template-columns: repeat(2, 1fr); }
          .stats-section { grid-template-columns: repeat(2, 1fr); }
          .footer-grid { grid-template-columns: 1fr; }
      }
      @media (max-width: 600px) {
          .gallery-grid { grid-template-columns: 1fr; }
          .stats-section { grid-template-columns: 1fr; }
          .page-header h1 { font-size: 28px; }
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
        <a href="index.php">خانه</a>
        <a href="about.php" class="active">درباره ما</a>
        <a href="index.php#news">اخبار و اطلاعیه‌ها</a>
        <a href="index.php#contact">تماس با ما</a>
    </div>
    <div class="navbar-buttons">
        <a href="login.php" class="btn-nav btn-login">ورود</a>
        <a href="activation.php" class="btn-nav btn-register">فعال‌سازی حساب</a>
    </div>
</nav>

<!-- هدر صفحه -->
<header class="page-header">
    <h1>درباره هنرستان نمونه</h1>
    <p>با تاریخچه، اهداف و فضای آموزشی هنرستان ما بیشتر آشنا شوید.</p>
</header>

<main class="container">
    
    <!-- بخش معرفی -->
    <section class="intro-section">
        <div class="intro-text">
            <h2>ما که هستیم؟</h2>
            <p>هنرستان نمونه با سال‌ها تجربه درخشان در آموزش فنی و حرفه‌ای، همواره تلاش کرده است محیطی امن، پویا و خلاق برای دختران فراهم کند. ما باور داریم که هر دانش‌آموز استعدادی منحصربه‌فرد دارد و وظیفه ما شکوفا کردن آن است.</p>
            <p>هدف ما تربیت نسلی توانمند، کارآفرین و ماهر است که با کسب مهارت‌های عملی، بتواند در بازار کار آینده بدرخشد یا در مقاطع بالاتر تحصیل کند.</p>
        </div>
        <div class="intro-image">
            <!-- عکس ساختمان مدرسه -->
            <img src="images/school-building.jpg" alt="ساختمان هنرستان">
        </div>
    </section>

    <!-- گالری تصاویر (جایگاه عکس‌ها) -->
    <section class="gallery-section">
        <h2 class="gallery-title">نگاهی به فضای هنرستان</h2>
        <div class="gallery-grid">
            
            <!-- عکس ۱ -->
            <div class="gallery-item">
                <img src="images/gallery1.jpg" alt="کارگاه طراحی دوخت" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'gallery-placeholder\'><span>🖼️</span>عکس کارگاه دوخت</div>';">
            </div>
            
            <!-- عکس ۲ -->
            <div class="gallery-item">
                <img src="images/gallery2.jpg" alt="سایت کامپیوتر" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'gallery-placeholder\'><span>🖼️</span>عکس سایت کامپیوتر</div>';">
            </div>
            
            <!-- عکس ۳ -->
            <div class="gallery-item">
                <img src="images/gallery3.jpg" alt="کتابخانه مدرسه" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'gallery-placeholder\'><span>🖼️</span>عکس کتابخانه</div>';">
            </div>
            
            <!-- عکس ۴ -->
            <div class="gallery-item">
                <img src="images/gallery4.jpg" alt="حیاط مدرسه" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'gallery-placeholder\'><span>🖼️</span>عکس حیاط مدرسه</div>';">
            </div>
            
            <!-- عکس ۵ -->
            <div class="gallery-item">
                <img src="images/gallery5.jpg" alt="سالن اجتماعات" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'gallery-placeholder\'><span>🖼️</span>عکس سالن اجتماعات</div>';">
            </div>
            
            <!-- عکس ۶ -->
            <div class="gallery-item">
                <img src="images/gallery6.jpg" alt="کلاس درس" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'gallery-placeholder\'><span>🖼️</span>عکس کلاس درس</div>';">
            </div>

        </div>
    </section>

    <!-- آمار و افتخارات -->
    <section class="stats-section">
        <div class="stat-box">
            <h3>+۵۰۰</h3>
            <p>دانش‌آموز فارغ‌التحصیل</p>
        </div>
        <div class="stat-box">
            <h3>۴</h3>
            <p>رشته تخصصی</p>
        </div>
        <div class="stat-box">
            <h3>+۲۰</h3>
            <p>معلم و کادر مجرب</p>
        </div>
        <div class="stat-box">
            <h3>+۱۵</h3>
            <p>افتخار استانی و کشوری</p>
        </div>
    </section>

</main>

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

</body>
</html>