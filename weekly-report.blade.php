<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Training Report</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<style>
    body{
        padding:40px 20px;
        margin:0;
        display:flex;
        justify-content:center;
        background-attachment: fixed;
    }

    .wrapper{
        width:min(960px, 100%);
        display:flex;
        flex-direction:column;
        gap:24px;
    }

    .box{
        border:1.5px solid rgba(28,126,214,0.25);
        padding:20px;
        width:100%;
        margin:0;
        box-sizing:border-box;
        border-radius:18px;
        background:#fff;
    }

    h2{
        text-align:center;
        font-size:30px;
        margin-bottom:6px;
    }

    .row{
        display:flex;
        flex-wrap:wrap;
        gap:18px;
        font-size:16px;
        font-weight:600;
        margin-bottom:12px;
        align-items:center;
    }

    .row label{
        width:220px;
        max-width:100%;
    }

    .small-input{
        width:100%;
        min-height:40px;
    }

    .header-row{
        display:flex;
        flex-wrap:wrap;
        justify-content:space-between;
        font-size:16px;
        font-weight:600;
        gap:12px;
        padding-bottom:15px;
        border-bottom:1px solid var(--border);
    }

    select, input[type="date"]{
        font-size:16px;
        padding:8px 12px;
    }

    .tasks-title{
        margin-top:20px;
        font-size:18px;
        font-weight:bold;
    }

    .tasks-list{
        margin-top:10px;
        line-height:2;
        font-size:16px;
        display:flex;
        flex-direction:column;
        gap:8px;
    }

    .task-row{
        display:flex;
        gap:14px;
        align-items:center;
    }

    .task-ta{
        flex:1;
        min-height:38px;
    }

    .supervisor-row{
        margin-top:30px;
        font-size:16px;
        font-weight:bold;
        display:flex;
        flex-wrap:wrap;
        gap:16px;
        align-items:center;
    }

    .supervisor-input{
        flex:1;
        min-width:220px;
    }

    .action-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 12px 28px;
        background: #eef4ff;
        color: #1864ab;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.2s ease;
        margin: 10px auto 0;
    }

    .action-btn:hover {
        background: #dbe7ff;
        transform: translateY(-1px);
    }
</style>
</head>

<body>

<form method="POST" action="{{ route('training.weekly.report.submit') }}">
@csrf

<div class="wrapper page-wrapper">

    <div style="text-align:center;">
        <p class="tag">Weekly follow-up</p>
        <h2>TRAINING REPORT</h2>
        <p class="muted">Use this log to document progress and keep your supervisor updated.</p>
    </div>

    <div class="box">
        <div class="row">
            <label>Student name:</label>
            <textarea class="small-input" name="student_name" required></textarea>
        </div>

        <div class="row">
            <label>Student number:</label>
            <textarea class="small-input" name="student_number"></textarea>
        </div>

        <div class="row">
            <label>Training organization:</label>
            <textarea class="small-input" name="training_organization"></textarea>
        </div>
    </div>

    <div class="box">
        <div class="header-row">
            <div>
                Report Number:
                <select name="report_number" required>
                    <option></option>
                    @for($i=1;$i<=20;$i++)
                        <option>{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div>
                Report Date:
                <input type="date" name="report_date" required>
            </div>
        </div>

        <div class="tasks-title">Training tasks that have been accomplished.</div>

        <div class="tasks-list">
            @for($i=1;$i<=7;$i++)
                <div class="task-row">
                    {{ $i }}-
                    <textarea class="task-ta" name="task_{{ $i }}"></textarea>
                </div>
            @endfor
        </div>

        <div class="supervisor-row">
            Supervisor:
            <textarea class="supervisor-input" name="supervisor"></textarea>
        </div>
    </div>

    <div class="box">
        <div class="row">
            <label>Head of Department:</label>
            <textarea class="supervisor-input" name="head_of_department"></textarea>
        </div>
    </div>

    <button class="action-btn" type="submit">
        Submit
    </button>

    <a href="{{ route('training') }}" class="action-btn">
        Back
    </a>

</div>
</form>

</body>
</html>

