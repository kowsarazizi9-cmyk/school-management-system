// =========================================================
// اسکریپت سایت
// =========================================================

document.addEventListener("DOMContentLoaded", function () {

  // ---------- منوی کناری در موبایل ----------
  const burger = document.getElementById("burger");
  const overlay = document.getElementById("overlay");
  const nav = document.getElementById("nav");

  function closeMenu() { document.body.classList.remove("menu-open"); }

  burger.addEventListener("click", function () {
    document.body.classList.toggle("menu-open");
  });
  overlay.addEventListener("click", closeMenu);

  // بستن منو بعد از کلیک روی یک لینک
  nav.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", closeMenu);
  });

  // ---------- اسلایدر بنر ----------
  const slider = document.getElementById("slider");
  if (slider) {
    const slides = Array.prototype.slice.call(slider.querySelectorAll(".slide"));
    const dotsBox = document.getElementById("sliderDots");
    let index = 0;
    let timer = null;

    const dots = slides.map(function (_, i) {
      const d = document.createElement("button");
      d.type = "button";
      d.setAttribute("aria-label", "بنر " + (i + 1));
      d.addEventListener("click", function () { show(i); restart(); });
      dotsBox.appendChild(d);
      return d;
    });

    function show(i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (s, n) { s.classList.toggle("active", n === index); });
      dots.forEach(function (d, n) { d.classList.toggle("active", n === index); });
    }

    function start() { timer = setInterval(function () { show(index + 1); }, 5000); }
    function stop() { clearInterval(timer); }
    function restart() { stop(); start(); }

    document.getElementById("sliderNext").addEventListener("click", function () { show(index + 1); restart(); });
    document.getElementById("sliderPrev").addEventListener("click", function () { show(index - 1); restart(); });
    slider.addEventListener("mouseenter", stop);
    slider.addEventListener("mouseleave", start);

    show(0);
    start();
  }

  // ---------- فرم پیشنهادات و انتقادات ----------
  const form = document.getElementById("feedbackForm");
  const msgBox = document.getElementById("formMsg");
  if (!form) return; // این صفحه فرم ندارد

  // تبدیل ارقام فارسی و عربی به انگلیسی برای بررسی شماره موبایل
  function toEnDigits(str) {
    return str
      .replace(/[۰-۹]/g, function (d) { return "۰۱۲۳۴۵۶۷۸۹".indexOf(d); })
      .replace(/[٠-٩]/g, function (d) { return "٠١٢٣٤٥٦٧٨٩".indexOf(d); });
  }

  function showMsg(text, ok) {
    msgBox.textContent = text;
    msgBox.className = "form__msg show " + (ok ? "ok" : "err");
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const phone = toEnDigits(form.elements["phone"].value.trim());
    const type = form.elements["type"].value;
    const message = form.elements["message"].value.trim();

    if (!type) {
      showMsg("لطفاً نوع پیام را انتخاب کنید.", false);
      return;
    }
    if (phone && !/^09\d{9}$/.test(phone)) {
      showMsg("شماره موبایل معتبر نیست (مثال: ۰۹۱۲۳۴۵۶۷۸۹).", false);
      return;
    }
    if (message.length < 10) {
      showMsg("متن پیام باید حداقل ۱۰ کاراکتر باشد.", false);
      return;
    }

    // TODO (مرحله بک‌اند): ارسال اطلاعات به PHP و ذخیره در MySQL
    showMsg("پیام شما با موفقیت ثبت شد. سپاسگزاریم! (نسخه نمایشی)", true);
    form.reset();
  });

});
