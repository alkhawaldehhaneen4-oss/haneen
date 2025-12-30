<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Meeting</title>
    <link rel="stylesheet" href="./style.css">

    <style>
        body {
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .wrapper {
            width: min(100%, 960px);
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        h1 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .panel {
            border: 1.5px solid rgba(28,126,214,0.2);
            padding: 20px 22px;
            background: #ffffff;
            border-radius: 16px;
        }

        .label {
            font-weight: bold;
            font-size: 15px;
            display: block;
            margin-bottom: 6px;
        }

        select,
        input[type="date"],
        input[type="text"],
        input[type="number"] {
            font-family: inherit;
            font-size: 15px;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 12px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        .title-input {
            min-height: 55px;
        }

        .inline-text {
            font-weight: bold;
            margin-right: 6px;
        }

        ol {
            margin: 0;
            padding-left: 22px;
        }

        ol li {
            margin-bottom: 10px;
        }

        .number-input {
            width: 100%;
            min-height: 34px;
        }

        .sign-input {
            width: 100%;
        }

        .submit-btn {
            margin-top: 10px;
            float: none;
            align-self: flex-end;
        }
    </style>
</head>
<body>

<div class="wrapper page-wrapper">

    <div style="text-align:center;">
        <p class="tag">Follow-up meeting</p>
        <h1>PROJECT MEETING</h1>
        <p class="muted">Document the main points covered during each meeting to keep everyone aligned.</p>
    </div>

    <!-- FORM START -->
    <form method="POST" action="{{ route('forms.store') }}">
        @csrf

        <div class="panel">
            <span class="label">PROJECT TITLE:</span>
            <input type="text" name="project_title" class="title-input" placeholder="Project name">
        </div>

        <div class="panel">

            <div class="row">
                <div class="field">
                    <span class="label">Meeting Number:</span>
                    <select name="meeting_number">
                        <option value="">Select…</option>
                        @for($i = 1; $i <= 20; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div class="field">
                    <span class="label">Meeting Date:</span>
                    <input type="date" name="meeting_date">
                </div>
            </div>

            <span class="label" style="margin-top: 10px;">What have been accomplished?</span>
            <ol>
                <li><input type="text" name="done_tasks[]" class="number-input"></li>
                <li><input type="text" name="done_tasks[]" class="number-input"></li>
                <li><input type="text" name="done_tasks[]" class="number-input"></li>
                <li><input type="text" name="done_tasks[]" class="number-input"></li>
            </ol>

            <span class="label" style="margin-top: 18px;">What expected to do until next meeting?</span>
            <ol>
                <li><input type="text" name="next_tasks[]" class="number-input"></li>
                <li><input type="text" name="next_tasks[]" class="number-input"></li>
                <li><input type="text" name="next_tasks[]" class="number-input"></li>
                <li><input type="text" name="next_tasks[]" class="number-input"></li>
            </ol>

            <div style="margin-top: 20px;" class="row">
                <div class="field">
                    <span class="inline-text">How many tasks have been completed?</span>
                    <input type="number" name="tasks_percent" min="0" max="100" style="max-width:140px;"> %
                </div>

                <div class="field">
                    <span class="inline-text">Supervisor:</span>
                    <input type="text" name="supervisor_signature" class="sign-input">
                </div>
            </div>

        </div>

        <div class="panel">
            <span class="inline-text">Head of Department:</span>
            <input type="text" name="hod_signature" class="sign-input">
        </div>

        <button class="btn submit-btn" type="submit">SUBMIT</button>

    </form>
    <!-- FORM END -->

    <div style="text-align: center; margin-top: 30px;">
        <a href="graduation.html"
           style="display: inline-block; padding: 12px 28px; background: #eef4ff; color: #1864ab;
                  border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none;">
            Back
        </a>
    </div>

</div>

</body>
</html>

