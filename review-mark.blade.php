<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>نموذج مراجعة علامة</title>

  <style>
    body {
      margin: 0;
      font-family: 'Cairo', sans-serif;
      background: #f5f7fb;
      color: #1f2a37;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      line-height: 1.6;
    }

    .form-box {
      background: #fff;
      padding: 40px;
      border-radius: 18px;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
      width: 100%;
      max-width: 800px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      color: #1c7ed6;
      margin-bottom: 35px;
      font-size: 26px;
      font-weight: bold;
    }

    .row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1.5px solid #e1e7ef;
      font-size: 14px;
      background: #fafcff;
      color: inherit;
      box-sizing: border-box;
    }

    textarea {
      min-height: 100px;
      resize: vertical;
    }

    .section {
      font-size: 16px;
      margin: 35px 0 20px;
      font-weight: bold;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border: 1px solid #e1e7ef;
    }

    th {
      background: rgba(28, 126, 214, 0.08);
    }

    .submit-btn {
      padding: 12px 30px;
      background: #1c7ed6;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
    }
  </style>
</head>

<body>

<form class="form-box" method="POST" action="{{ route('review-mark.store') }}">
  @csrf

  <h1>نموذج مراجعة علامة</h1>

  <div class="row">
    <select name="semester">
      <option disabled selected>الفصل الدراسي</option>
      <option {{ old('semester')=='الأول' ? 'selected' : '' }}>الأول</option>
      <option {{ old('semester')=='الثاني' ? 'selected' : '' }}>الثاني</option>
      <option {{ old('semester')=='الصيفي' ? 'selected' : '' }}>الصيفي</option>
    </select>

    <input name="academic_year" placeholder="العام الدراسي" value="{{ old('academic_year') }}">
  </div>

  <div class="row">
    <input name="course_name" placeholder="اسم المادة" value="{{ old('course_name') }}">
    <input name="course_no" placeholder="رقم المادة" value="{{ old('course_no') }}">
    <input name="section_no" placeholder="رقم الشعبة" value="{{ old('section_no') }}">
  </div>

  <input name="before_mark" placeholder="العلامة قبل المراجعة" value="{{ old('before_mark') }}">

  <div class="section">العلامات قبل التعديل</div>

  <table>
    <tr>
      <th>الأول</th><th>الثاني</th><th>مشاركة</th><th>نهائي</th><th>%</th><th>كتابة</th>
    </tr>
    <tr>
      <td><input name="b_first" value="{{ old('b_first') }}"></td>
      <td><input name="b_second" value="{{ old('b_second') }}"></td>
      <td><input name="b_participation" value="{{ old('b_participation') }}"></td>
      <td><input name="b_final" value="{{ old('b_final') }}"></td>
      <td><input name="b_total_num" value="{{ old('b_total_num') }}"></td>
      <td><input name="b_total_text" value="{{ old('b_total_text') }}"></td>
    </tr>
  </table>

  <div class="section">مبرر التعديل</div>
  <textarea name="reason">{{ old('reason') }}</textarea>

  <div class="section">العلامات بعد التعديل</div>

  <table>
    <tr>
      <th>الأول</th><th>الثاني</th><th>مشاركة</th><th>نهائي</th><th>%</th><th>كتابة</th>
    </tr>
    <tr>
      <td><input name="a_first" value="{{ old('a_first') }}"></td>
      <td><input name="a_second" value="{{ old('a_second') }}"></td>
      <td><input name="a_participation" value="{{ old('a_participation') }}"></td>
      <td><input name="a_final" value="{{ old('a_final') }}"></td>
      <td><input name="a_total_num" value="{{ old('a_total_num') }}"></td>
      <td><input name="a_total_text" value="{{ old('a_total_text') }}"></td>
    </tr>
  </table>

  <input name="teacher_name" placeholder="اسم مدرس المادة" value="{{ old('teacher_name') }}">

  <div style="text-align:center;margin-top:30px">
    <button type="submit" class="submit-btn">إرسال</button>
  </div>

  <div style="text-align:center;margin-top:20px">
    <a href="{{ route('lectures.index') }}">الرجوع</a>
  </div>

</form>

</body>
</html>
