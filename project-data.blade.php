<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>بيانات مشروع التخرج - نموذج الطالب</title>


    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            direction: rtl;
            text-align: right;
        }
        .container {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .students-grid {
            display: grid;
            gap: 14px;
        }
        .student-block {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            background: #fff;
        }
        .student-block h3 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 18px;
        }
        .split-inline {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
    </style>
</head>

<body>

<main class="page-wrapper container">

    <header style="text-align:center;">
        <p class="tag">Student Submission</p>
        <h1>بيانات مشروع التخرج</h1>
        <p class="muted">املأ النموذج بدقة ليتسنى للجنة متابعة تفاصيل مشروعك.</p>
    </header>


    <form method="POST" action="{{ route('graduation.project-data.store') }}">
        @csrf

        <section class="section-card form-grid">
            <h2 class="section-title">معلومات المشروع</h2>

            <div>
                <label>اسم المشروع</label>
                <input type="text" name="project_title" placeholder="اكتب عنوان المشروع" required>
            </div>

            <div>
                <label>وصف المشروع Project Description</label>
                <textarea name="project_description" placeholder="اذكر الفكرة العامة، المشكلة، وقيمة المشروع."></textarea>
            </div>

            <div>
                <label>الهدف من المشروع Project Objectives</label>
                <textarea name="project_objectives" placeholder="عدد الأهداف الرئيسية التي سيتم تحقيقها."></textarea>
            </div>

            <div>
                <label>متطلبات المشروع Project Requirements</label>
                <textarea name="project_requirements" placeholder="المصادر، الأدوات، والبيانات اللازمة."></textarea>
            </div>
        </section>

        <section class="section-card">
            <h2 class="section-title">بيانات الطلاب</h2>

            <div class="students-grid">

                <div class="student-block">
                    <h3>الطالب الأول</h3>
                    <label>اسم الطالب</label>
                    <input type="text" name="students[0][name]" placeholder="الاسم الثلاثي">

                    <label>Email</label>
                    <input type="email" name="students[0][email]" placeholder="example@email.com">
                </div>

                <div class="student-block">
                    <h3>الطالب الثاني</h3>
                    <label>اسم الطالب</label>
                    <input type="text" name="students[1][name]">

                    <label>Email</label>
                    <input type="email" name="students[1][email]">
                </div>

                <div class="student-block">
                    <h3>الطالب الثالث</h3>
                    <label>اسم الطالب</label>
                    <input type="text" name="students[2][name]">

                    <label>Email</label>
                    <input type="email" name="students[2][email]">
                </div>

            </div>
        </section>

        <section class="section-card">
            <h2 class="section-title">بيانات المشرف</h2>

            <div class="split-inline">
                <div>
                    <label>اسم المشرف</label>
                    <input type="text" name="supervisor_name">
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="supervisor_email">
                </div>
            </div>
        </section>

        <button type="submit" class="btn" style="width:220px; margin:0 auto;">
            إرسال البيانات
        </button>
    </form>

    <div style="text-align: center; margin-top: 30px;">
        <a href="graduation.html"
           style="display: inline-block; padding: 12px 28px; background: #eef4ff; color: #1864ab; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none;">
            الرجوع
        </a>
    </div>

</main>

</body>
</html>
