<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>نماذج مشاريع التخرج</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');

    :root {
      --bg: #f5f7fb;
      --card-bg: #ffffff;
      --primary: #1c7ed6;
      --primary-dark: #1864ab;
      --text: #1f2a37;
      --muted: #6c7a89;
      --shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Cairo', sans-serif;
      background: var(--bg);
      color: var(--text);
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .card {
      background: var(--card-bg);
      padding: 30px;
      border-radius: 18px;
      box-shadow: var(--shadow);
      width: 100%;
      max-width: 600px;
      text-align: center;
    }

    h1 {
      color: var(--primary);
      margin-bottom: 16px;
      font-size: 24px;
    }

    p {
      color: var(--muted);
      margin-bottom: 28px;
    }

    .buttons {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 14px 30px;
      background: var(--primary);
      color: #fff;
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

    .back {
      margin-top: 20px;
      font-size: 14px;
      color: var(--muted);
      display: inline-block;
      text-decoration: none;
    }
  </style>
</head>

<body>

  <main class="card">
    <h1>نماذج مشاريع التخرج</h1>
    <p>اختر النموذج الذي ترغب بتعبئته</p>

    <div class="buttons">
      <a class="btn" href="{{ route('graduation.project.data') }}">
        بيانات مشروع التخرج
      </a>

      <a class="btn" href="{{ route('graduation.project.agreement') }}">
        اتفاقية مشروع تخرج
      </a>

      <a class="btn" href="{{ route('graduation.project.meeting') }}">
       تقرير الاجتماع مع المشرف
      </a>

      <a class="btn" href="{{ route('graduation.project.proposal') }}">
        اقتراح فكرة مشروع التخرج
      </a>
    </div>

    <a class="back" href="{{ route('graduation') }}">
      الرجوع للصفحة الرئيسية
    </a>
  </main>

</body>
</html>
