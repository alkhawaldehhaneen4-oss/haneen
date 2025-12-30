<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>صفحة النماذج</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');

    :root {
      --bg: #f5f7fb;
      --card-bg: #ffffff;
      --primary: #1c7ed6;
      --primary-dark: #1864ab;
      --accent: #30bb88;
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
      font-family: 'Cairo', sans-serif;
      background: var(--bg);
      color: var(--text);
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      line-height: 1.6;
    }

    .page-wrapper {
      background: var(--card-bg);
      padding: 30px;
      border-radius: 18px;
      box-shadow: var(--shadow);
      width: 100%;
      max-width: 900px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 18px;
      font-size: 24px;
      font-weight: bold;
    }

    p.muted {
      text-align: center;
      color: var(--muted);
      font-size: 16px;
      margin-bottom: 24px;
    }

    .buttons-grid {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 14px 30px;
      background: var(--primary);
      color: white;
      font-size: 18px;
      font-weight: bold;
      border-radius: 12px;
      text-decoration: none;
      transition: background 0.3s ease, transform 0.3s ease;
    }

    .btn:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
    }

    .btn-secondary {
      background: var(--accent);
      color: #5f3e02;
    }
  </style>
</head>

<body>

  <main class="page-wrapper">
    <h1>اختيار نوع النموذج</h1>
    <p class="muted">اختر نوع النموذج الذي ترغب</p>

    <div class="buttons-grid">
      <a class="btn" href="{{ route('training') }}">
        النماذج المخصصة للتدريب الميداني
      </a>

      <a class="btn btn-secondary" href="{{ route('graduation') }}">
        النماذج المخصصة لمشاريع التخرج
      </a>

      <a class="btn" href="{{ route('lectures') }}">
        النماذج المخصصة للمحاضرات والمواد
      </a>
    </div>

    <div style="text-align: center; margin-top: 30px;">
      <a href="{{ route('index') }}"
         style="font-size: 14px; color: var(--muted); display: inline-block; text-decoration: none;">
        الرجوع للصفحة الرئيسية
     
 </a>


    </div>


  </main>

</body>
</html>


