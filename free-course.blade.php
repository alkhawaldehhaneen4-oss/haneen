<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نموذج تسجيل مادة حرة</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<style>
    body { direction: rtl; }

    .title {
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .main-box {
        border: 1.5px dashed rgba(28,126,214,0.4);
        padding: 22px;
        margin-bottom: 25px;
        border-radius: 16px;
        background: rgba(255,255,255,0.75);
    }

    .form-row {
        display: grid;
        grid-template-columns: 180px 1fr;
        gap: 14px;
        align-items: center;
        margin-bottom: 14px;
        font-size: 15px;
    }

    .form-row label { font-weight: 700; }

    .short { max-width: 240px; }
    .medium { max-width: 320px; }

    .helper-box {
        background: rgba(255, 169, 77, 0.12);
        border-radius: 14px;
        padding: 14px 18px;
        color: #6b3b05;
        font-size: 14px;
        line-height: 1.7;
        border: 1px solid rgba(255, 169, 77, 0.3);
    }
</style>

<script>
    const majors = {
        "كلية الشيخ نوح القضاة للشريعة والقانون": ["الفقه وأصوله", "القانون"],
        "كلية الدعوة وأصول الدين": ["أصول الدين", "الأداء الصوتي والتجويد", "القراءات القرآنية"],
        "كلية العلوم التربوية": ["تربية الطفولة المبكرة", "التربية الخاصة", "معلم صف", "الإرشاد والصحة النفسية"],
        "كلية الآداب والعلوم": ["اللغة العربية وآدابها", "التاريخ والحضارة الإسلامية", "اللغة الإنجليزية وآدابها", "الرياضيات", "الكيمياء"],
        "كلية المال والأعمال": ["المحاسبة", "نظم المعلومات الإدارية", "المصارف الإسلامية", "العلوم المالية والمصرفية", "إدارة الأعمال"],
        "كلية تكنولوجيا المعلومات": ["علم الحاسوب", "أمن وسرية الشبكات والمعلومات", "هندسة البرمجيات", "نظم شبكات الحاسوب"],
        "كلية الفنون والعمارة الإسلامية": ["الفنون الإسلامية والتطبيقية"],
        "كلية المذاهب الفقهية": ["الفقه الحنفي", "الفقه الشافعي", "الفقه المالكي", "الإصلاح الأسري", "القضاء والإفتاء"]
    };

    function loadColleges() {
        const collegeSelect = document.getElementById("college");
        Object.keys(majors).forEach(college => {
            const opt = document.createElement("option");
            opt.value = college;
            opt.textContent = college;
            collegeSelect.appendChild(opt);
        });
    }

    function updateMajors() {
        const college = document.getElementById("college").value;
        const majorSelect = document.getElementById("major");
        majorSelect.innerHTML = '<option disabled selected>اختر التخصص</option>';
        if (majors[college]) {
            majors[college].forEach(m => {
                const opt = document.createElement("option");
                opt.value = m;
                opt.textContent = m;
                majorSelect.appendChild(opt);
            });
        }
    }

    window.onload = loadColleges;
</script>
</head>

<body>
<div class="page page-wrapper">

    <div class="title">نموذج تسجيل مادة حرة</div>
    <p class="muted" style="text-align:center;margin-top:-18px;margin-bottom:18px;">
        يرجى التأكد من صحة البيانات لكي يتم اعتماد طلب المادة الحرة.
    </p>

    <form method="POST" action="{{ route('lectures.free-course.store') }}">
        @csrf

        <div class="main-box">

            <div class="form-row">
                <label>اسم الطالب:</label>
                <input name="student_name">
            </div>

            <div class="form-row">
                <label>الرقم الجامعي:</label>
                <input name="student_id" class="short">
            </div>

            <div class="form-row">
                <label>الكلية:</label>
                <select id="college" name="college" class="medium" onchange="updateMajors()">
                    <option disabled selected>اختر الكلية</option>
                </select>
            </div>

            <div class="form-row">
                <label>التخصص:</label>
                <select id="major" name="major" class="medium">
                    <option disabled selected>اختر التخصص</option>
                </select>
            </div>

            <div class="form-row">
                <label>المادة الحرة المراد تسجيلها:</label>
                <input name="course_name" class="short">
            </div>

            <div class="form-row">
                <label>رقم المادة:</label>
                <input name="course_number" class="short">
            </div>

            <div class="form-row">
                <label>رقم السطر:</label>
                <input name="section_number" class="short">
            </div>

            <div class="form-row">
                <label>وزن المادة:</label>
                <select name="course_weight" class="short">
                    <option>1</option><option>2</option><option>3</option><option>4</option>
                </select>
            </div>

            <div class="form-row">
                <label>التاريخ:</label>
                <input type="date" name="date" class="short">
            </div>

        </div>

        <div class="form-row">
            <label>اسم المرشد الأكاديمي:</label>
            <input name="advisor_name" class="medium">
        </div>

        <div class="helper-box">
            تأكد من موافقة المرشد ورئيس القسم قبل إرسال الطلب النهائي.
        </div>

        <div class="form-row">
            <label>اسم رئيس القسم:</label>
            <input name="head_department" class="medium">
        </div>

        <div style="display:flex;justify-content:center;margin-top:28px;">
            <button type="submit" class="btn">إرسال الطلب</button>
        </div>
    </form>

    <div style="text-align: center; margin-top: 30px;">
      <a href="{{ route('lectures') }}"
         style="display:inline-block;padding:12px 28px;background:#eef4ff;color:#1864ab;border-radius:12px;font-size:15px;font-weight:600;text-decoration:none;">
        الرجوع
      </a>
    </div>

</div>
</body>
</html>
