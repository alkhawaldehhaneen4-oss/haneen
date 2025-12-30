<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Project Proposal Form</title>
    <link rel="stylesheet" href="./style.css">

    <style>
        body {
            direction: ltr;
        }
        .wrapper {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .wrapper header {
            text-align: center;
        }
        .wrapper h1 {
            letter-spacing: 2px;
            margin-bottom: 6px;
        }
        .wrapper p {
            color: var(--muted);
            margin: 0;
        }
    </style>
</head>

<body>

<main class="page-wrapper wrapper">
    <header>
        <p class="tag">Project proposal</p>
        <h1>PROJECT PROPOSAL</h1>
        <p>Provide a concise overview that helps the committee evaluate the idea.</p>
    </header>

    <!-- FORM START -->
    <form method="POST" action="{{ route('forms.store') }}" class="form-grid">
        @csrf

        <div>
            <label>PROJECT TITLE</label>
            <input type="text" name="title" placeholder="Enter a short descriptive title">
        </div>

        <div>
            <label>PROJECT DESCRIPTION</label>
            <textarea name="description" placeholder="Summarize the concept, target users, and expected outcome."></textarea>
        </div>

        <div>
            <label>PROJECT OBJECTIVES</label>
            <textarea name="objectives" placeholder="List the measurable objectives you aim to achieve."></textarea>
        </div>

        <div>
            <label>PROJECT REQUIREMENTS</label>
            <textarea name="requirements" placeholder="Mention key resources, tools, and data needed."></textarea>
        </div>

        <button type="submit" class="btn" style="justify-self:flex-start;">
            Submit Proposal
        </button>

    </form>
    <!-- FORM END -->

    <div style="text-align: center; margin-top: 30px;">
        <a href="graduation.html"
           style="display: inline-block; padding: 12px 28px; background: #eef4ff; color: #1864ab;
                  border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none;">
            Back
        </a>
    </div>
</main>

</body>
</html>
