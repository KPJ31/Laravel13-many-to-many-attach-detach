<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Courses')</title>
    <style>
        body { margin: 0; background: #f4f6fb; color: #202638; font: 16px Arial, sans-serif; }
        header { background: #243b70; color: white; padding: 18px max(24px, calc((100% - 960px) / 2)); }
        header a { color: white; margin-right: 22px; text-decoration: none; font-weight: bold; }
        main { max-width: 960px; margin: 32px auto; padding: 0 20px; }
        h1, h2 { color: #243b70; }
        .card { background: white; border: 1px solid #dce2ee; border-radius: 10px; padding: 22px; margin: 16px 0; }
        .row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        label { display: block; margin: 14px 0 6px; font-weight: bold; }
        input, textarea, select { box-sizing: border-box; width: 100%; padding: 10px; border: 1px solid #b9c3d5; border-radius: 6px; font: inherit; }
        input[type="checkbox"] { width: auto; margin: 0; accent-color: #3157a4; }
        .course-option { display: flex; align-items: center; gap: 10px; padding: 12px 0; border-bottom: 1px solid #e4e8ef; }
        .course-option label { margin: 0; font-weight: normal; }
        button, .button { display: inline-block; border: 0; border-radius: 6px; padding: 10px 14px; background: #3157a4; color: white; text-decoration: none; font: inherit; cursor: pointer; }
        .secondary { background: #e8edf7; color: #243b70; }
        .danger { background: #a93645; }
        .inline { display: inline; }
        .message { padding: 12px; background: #e3f5e9; border-radius: 6px; }
        .error { color: #a93645; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 8px; border-bottom: 1px solid #e4e8ef; }
        @media (max-width: 600px) { .row { align-items: flex-start; flex-direction: column; } table { font-size: 14px; } }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('courses.index') }}">Courses</a>
    </header>
    <main>
        @if (session('success'))
            <p class="message">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
