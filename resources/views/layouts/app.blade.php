<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f1340">
    <title>@yield('title', 'Student Courses') | Campus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="topbar">
        <div class="container-x topbar-inner">
            <span>STUDENT &amp; COURSE MANAGEMENT</span>
            <span class="topbar-note">A simple learning workspace</span>
        </div>
    </div>

    <header class="site-header">
        <div class="container-x nav-inner">
            <a class="brand" href="{{ route('students.index') }}" aria-label="Campus home">
                <span class="brand-mark" aria-hidden="true">C</span>
                <span class="brand-copy">
                    <strong>Campus</strong>
                    <small>Student records</small>
                </span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('students.index') }}" @if (request()->routeIs('students.*')) aria-current="page" @endif>
                    Students
                </a>
                <a href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>
                    Courses
                </a>
            </nav>

            <span class="nav-note">Many-to-many learning project</span>
        </div>
    </header>

    <main id="main-content">
        <section class="page-hero" aria-labelledby="page-title">
            <div class="hero-grid" aria-hidden="true"></div>
            <div class="hero-orb hero-orb-blue" aria-hidden="true"></div>
            <div class="hero-orb hero-orb-gold" aria-hidden="true"></div>
            <div class="container-x hero-inner">
                <p class="eyebrow"><span></span>@yield('eyebrow', 'CAMPUS MANAGEMENT')</p>
                <div class="hero-content">
                    <div class="hero-copy">
                        <h1 id="page-title">@yield('page-heading', 'Student and course records')</h1>
                        @hasSection('page-description')
                            <p>@yield('page-description')</p>
                        @endif
                    </div>
                    @yield('page-action')
                </div>
            </div>
        </section>

        <div class="container-x page-content">
            @if (session('success'))
                <div class="flash-message" role="status">
                    <span class="flash-icon" aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container-x footer-inner">
            <div>
                <span class="footer-brand">Campus</span>
                <p>A focused space to manage students, courses, and enrollments.</p>
            </div>
            <span class="footer-note">Laravel many-to-many practice project</span>
        </div>
    </footer>
</body>
</html>
