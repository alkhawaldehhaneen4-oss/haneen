<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Management System</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');

    :root {
      --bg: #f5f7fb;
      --card-bg: #ffffff;
      --primary: #1c7ed6;
      --primary-dark: #1864ab;
      --accent: #ffa94d;
      --text: #1f2a37;
      --muted: #6c7a89;
      --border: #e1e7ef;
      --shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Cairo', sans-serif;
      background: radial-gradient(circle at top, rgba(28, 126, 214, 0.12), transparent 50%) var(--bg);
      color: var(--text);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      text-align: center;
    }

    .card {
      background: var(--card-bg);
      border-radius: 18px;
      padding: 30px;
      box-shadow: var(--shadow);
      width: min(100%, 540px);
    }

    h1 {
      font-size: 24px;
      margin-bottom: 12px;
    }

    p {
      margin-bottom: 14px;
    }

    .muted {
      color: var(--muted);
      font-size: 14px;
    }

    .hero-image {
      width: 180px;
      max-width: 100%;
      margin: 20px auto;
      display: block;
    }

    a {
      display: inline-block;
      margin-top: 10px;
      padding: 12px 30px;
      background: var(--primary);
      color: #fff;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
    }

    a:hover {
      background: var(--primary-dark);
    }
  </style>
</head>

<body>
  <main class="card">
    <h1>اهلًا بكم في منصتنا المخصصة لطلاب الجامعات لتسهيل تقديم جميع الوثائق</h1>

    <!-- الصورة -->
    <img src="{{ asset('images/pic01.jpeg') }}" alt="صورة المنصة" class="hero-image">

    <p class="muted">
      المنصة مختصة للتسهيل على الطلاب تقديم جميع الوثائق الجامعية
    </p>

    <p>
      يسعدنا استقبالكم في منصتنا الداعمة لطلاب الجامعة في مختلف شؤونهم الأكاديمية،
      من مشاريع التخرج إلى الأعذار والتدريب الميداني والمواد الحرة،
      لتوفير تجربة جامعية أسهل وأكثر تنظيمًا.
    </p>

    <a href="/login">تسجيل الدخول</a>
  </main>
</body>
</html>


