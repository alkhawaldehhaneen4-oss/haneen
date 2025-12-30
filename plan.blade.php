<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>خطة التدريب العملي</title>

  <!-- CSS العام تبع المشروع -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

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
      font-family: 'Cairo', sans-serif;
      background: var(--bg);
      color: var(--text);
      padding: 40px 20px;
      display: flex;
      justify-content: center;
    }

    .form-box {
      background: var(--card-bg);
      padding: 40px;
      border-radius: 18px;
      box-shadow: var(--shadow);
      width: 100%;
      max-width: 900px;
    }

    h1 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 20px;
      font-size: 26px;
      font-weight: bold;
    }

    p {
      font-size: 16px;
      margin-bottom: 10px;
      line-height: 1.8;
    }

    ul {
      padding-right: 20px;
      margin-bottom: 20px;
    }

    ul li {
      margin-bottom: 8px;
    }

    .back-wrap {
      text-align: center;
      margin-top: 30px;
    }

    .back-btn {
      display: inline-block;
      padding: 12px 28px;
      background: #eef4ff;
      color: var(--primary-dark);
      border-radius: 12px;
      font-size: 15px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .back-btn:hover {
      background: #dbe7ff;
      transform: translateY(-1px);
    }
  </style>
</head>

<body>

  <div class="form-box">
    <h1>خطة التدريب العملي</h1>

    <p>1- التدريب الميداني هو جهد مشترك بين الطالب ومشرفه الميداني ومشرفه الأكاديمي.</p>
    <p>2- يجب أن يتدرب الطالب ما مجموعه 280 ساعة في شركة التدريب.</p>
    <p>3- يجب أن يحصل الطالب على كتاب من الكلية موجَّه للشركة وبناءً عليه يحصل على موافقة الشركة للتدريب فيها.</p>

    <p>4- تتضمن مجالات التدريب للطلبة مجالات تكنولوجيا المعلومات مثل:</p>
    <ul>
      <li>Client side development (front end)</li>
      <li>Back end development</li>
      <li>Software and Website Development</li>
      <li>Computer networks</li>
      <li>Quality assurance</li>
      <li>Mobile application development</li>
      <li>Computer hardware</li>
    </ul>

    <p>5- يقدم الطالب 6 تقارير على الأقل عن المهام التي أنجزها أو حتى المشاريع التي شارك فيها خلال أسبوع أو أسبوعين.</p>
    <p>6- تقوم الشركة بتقييم الطالب بعد نهاية التدريب تقييمًا سريًا لا يطلع عليه الطالب.</p>
    <p>7- يقوم الطالب بكتابة التقرير النهائي للتدريب الميداني ومناقشته مع المشرف الأكاديمي.</p>

    <div class="back-wrap">
      <a href="{{ route('training') }}" class="back-btn">
        back
      </a>
    </div>
  </div>

</body>
</html>

