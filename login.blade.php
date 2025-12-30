<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>

  <!-- CSS الرئيسي -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <style>
    body {
      direction: rtl;
      padding: 80px 20px;
      display: flex;
      justify-content: center;
    }

    .login-card {
      width: min(100%, 420px);
      display: flex;
      flex-direction: column;
      gap: 18px;
      text-align: center;
    }

    .login-card h2 {
      font-size: 32px;
      margin-bottom: 8px;
    }

    input {
      text-align: right;
    }

    .helper {
      color: var(--muted);
      font-size: 14px;
      margin-top: -8px;
    }

    .error-box {
      color: #b00020;
      font-size: 14px;
      text-align: right;
    }
  </style>
</head>

<body>
  <div class="card login-card">

    <div>
      <p class="tag">Welcome back</p>
      <h2>تسجيل الدخول</h2>
      <p>أدخل بيانات حسابك للوصول إلى النماذج.</p>
    </div>

    
    @if ($errors->any())
      <div class="error-box">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <!-- Laravel Form -->
    <form class="form-grid" method="POST" action="{{ route('login.post') }}">
      @csrf

      <div>
        <label>الرقم الجامعي</label>
        <input
          type="text"
          name="student_id"
          placeholder="0123456789"
          required>
      </div>

      <div>
        <label>كلمة المرور</label>
        <input
          type="password"
          name="password"
          placeholder="••••••"
          required>
      </div>

      <span class="helper">
        في حال نسيت كلمة المرور تواصل مع منسق المشروع.
      </span>

      <button type="submit" class="btn" style="width:100%;">
        دخول
      </button>
    </form>

    <div style="text-align: center; margin-top: 20px;">
      <a href="{{ route('index') }}"
         style="color: var(--muted); font-size: 14px; text-decoration: none;">
        الرجوع للصفحة الرئيسية
      </a>
    </div>

  </div>
</body>
</html>

