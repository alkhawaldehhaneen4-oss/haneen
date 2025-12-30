<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Agreement</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .wrapper {
            width: min(1080px, 100%);
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        h1 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        label {
            font-weight: bold;
            font-size: 15px;
            display: block;
            margin-top: 10px;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            font-size: 15px;
        }
        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(240px,1fr));
            gap: 18px;
        }
        .students-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            margin-top: 10px;
        }
        .students-table th {
            padding: 12px;
            text-align: center;
            font-weight: bold;
            background: rgba(28,126,214,0.08);
            border: 1px solid var(--border);
        }
        .students-table td {
            padding: 10px;
            border: 1px solid var(--border);
            background: #fff;
        }
        .agreement-box {
            border: 1px solid #000;
            padding: 12px;
            margin-top: 15px;
            font-size: 14px;
            border-radius: 6px;
            background: #ffffff;
        }
        .submit-btn {
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="wrapper page-wrapper">

    <h1>PROJECT AGREEMENT</h1>
    <p class="muted" style="text-align:center;">
        This agreement ensures alignment between students and supervisor before starting the graduation project journey.
    </p>


    <form method="POST" action="{{ route('graduation.project-agreement.store') }}">
        @csrf

        <label>PROJECT TITLE:</label>
        <input type="text" name="project_title" required>

        <div class="row">
            <div>
                <label>SUPERVISOR:</label>
                <input type="text" name="supervisor_name">
            </div>
            <div>
                <label>EMAIL:</label>
                <input type="email" name="supervisor_email">
            </div>
        </div>

        <label style="margin-top:20px;">STUDENTS:</label>

        <table class="students-table table">
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Faculty</th>
                <th>Major</th>
                <th>Email</th>
            </tr>

            @for($i = 0; $i < 3; $i++)
            <tr>
                <td>{{ $i+1 }}.</td>
                <td><input type="text" name="students[{{ $i }}][name]"></td>
                <td>
                    <select name="students[{{ $i }}][faculty]" onchange="updateMajors(this, 'major{{ $i }}')">
                        <option value="">Select faculty</option>
                        <option>كلية الاداب والعلوم</option>
                        <option>كلية العلوم التربوية</option>
                        <option>كلية المذاهب الفقهية</option>
                        <option>كلية الفنون والعمارة الاسلامية</option>
                        <option>كلية المال والاعمال</option>
                        <option>كلية الشيخ نوح القضاة للشريعة والقانون</option>
                        <option>كلية تكنولوجيا المعلومات</option>
                        <option>كلية الدعوة واصول الدين</option>
                    </select>
                </td>
                <td>
                    <select id="major{{ $i }}" name="students[{{ $i }}][major]">
                        <option value="">Select major</option>
                    </select>
                </td>
                <td><input type="email" name="students[{{ $i }}][email]"></td>
            </tr>
            @endfor
        </table>

        <label>WEEKLY MEETING:</label>

        <div class="row" style="margin-top:12px;">
            <div>
                <label>TIME:</label>
                <input type="text" name="meeting_time" placeholder="e.g. 11:00 AM">
            </div>
            <div>
                <label>DAY:</label>
                <select name="meeting_day">
                    <option value="">Select day</option>
                    <option>Saturday</option>
                    <option>Sunday</option>
                    <option>Monday</option>
                    <option>Tuesday</option>
                    <option>Wednesday</option>
                    <option>Thursday</option>
                </select>
            </div>
        </div>

        <label>Agreement:</label>

        <div class="agreement-box">
           
        
        </div>

        <button type="submit" class="btn submit-btn">SUBMIT</button>
    </form>

    <div style="text-align: center; margin-top: 30px;">
        <a href="graduation.html" class="action-btn">Back</a>
    </div>

</div>

<script>
 
</script>

</body>
</html>


