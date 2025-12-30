<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>نموذج اعتذار</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <style>
    body {
      margin: 0;
      font-family: 'Cairo', sans-serif;
      background: #f5f7fb;
      color: #1f2a37;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
    }

    .form-box {
      background: #fff;
      padding: 30px;
      border-radius: 18px;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
      width: 100%;
      max-width: 600px;
    }

    .title {
      font-size: 24px;
      font-weight: bold;
      color: #1c7ed6;
      margin-bottom: 20px;
      text-align: center;
    }

    .text {
      font-size: 16px;
      margin-bottom: 14px;
    }

    select, input[type="date"], textarea {
      width: 100%;
      padding: 10px;
      border-radius: 12px;
      border: 1.5px solid #e1e7ef;
      font-size: 15px;
      margin-bottom: 20px;
      background: #fafcff;
      color: inherit;
    }

    textarea {
      min-height: 100px;
      resize: vertical;
    }

    .upload {
      font-size: 16px;
      margin-top: 20px;
    }

    .preview {
      display: none;
      margin-top: 10px;
    }

    .preview img {
      max-width: 100%;
      max-height: 200px;
      object-fit: cover;
    }

    .submit-wrap {
      text-align: center;
      margin-top: 20px;
    }

    .btn {
      padding: 12px 30px;
      background: #1c7ed6;
      color: white;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 12px;
      cursor: pointer;
    }
  </style>
</head>

<body>

<form class="form-box"
      method="POST"
      action="{{ route('lectures.absence.store') }}"
      enctype="multipart/form-data">

  @csrf

  <div class="title">لمن يهمه الأمر</div>

  <div class="text">
    يرجى العلم بأني قد تغيّبت عن المحاضرة في يوم
    <select name="day">
      <option value="الأحد">الأحد</option>
      <option value="الإثنين">الإثنين</option>
      <option value="الثلاثاء">الثلاثاء</option>
      <option value="الأربعاء">الأربعاء</option>
      <option value="الخميس">الخميس</option>
    </select>
    الموافق
    <input type="date" name="date">
  </div>

  <div class="text">وذلك</div>

  <textarea name="reason" placeholder="اكتب سبب الغياب هنا"></textarea>

  <div class="upload">
    إرفاق صورة (اختياري):
    <input id="imgUpload" type="file" name="attachment" accept="image/*">
    <div id="preview" class="preview">
      <img id="imgPreview">
    </div>
  </div>

  <div class="text">اسم الدكتور:</div>
  <textarea name="doctor_name" placeholder="اكتب اسم الدكتور هنا"></textarea>

  <div class="text">
    للتفضل بالعلم وإجراء ما ترونه مناسبًا، لطفًا.
  </div>

  <div class="text">
    وتفضلوا بقبول فائق الاحترام ...
  </div>

  <div class="submit-wrap">
    <button type="submit" class="btn submit-btn">إرسال</button>
  </div>

  <div style="text-align: center; margin-top: 20px;">
    <a href="{{ route('lectures') }}"
       style="display: inline-block; padding: 12px 28px; background: #eef4ff; color: #1864ab; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none;">
      الرجوع
    </a>
  </div>

</form>

<script>
  const input = document.getElementById('imgUpload');
  const preview = document.getElementById('preview');
  const img = document.getElementById('imgPreview');

  input.addEventListener('change', e => {
    const file = e.target.files[0];
    if (!file) {
      preview.style.display = 'none';
      return;
    }
    img.src = URL.createObjectURL(file);
    preview.style.display = 'block';
  });
</script>

</body>
</html>
