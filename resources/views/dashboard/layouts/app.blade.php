<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>لوحة التحكم - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body, h1, h2, h3, button, input, label, a, textarea, th, td {
            font-family: 'Tajawal', sans-serif !important;
        }
    </style>
</head>
<body>
<div class="app">
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="user">
            <div class="avatar">MA</div>
            <h3>Mohammed</h3>
        </div>
        <nav>
            <a href="{{ route('dashboard.profile.index') }}" class="nav-link {{ request()->is('dashboard/profile*') ? 'active' : '' }}">Profile</a>
            <a href="{{ route('dashboard.about.index') }}" class="nav-link {{ request()->is('dashboard/about*') ? 'active' : '' }}">About</a>
            <a href="{{ route('dashboard.projects.index') }}" class="nav-link {{ request()->is('dashboard/projects*') ? 'active' : '' }}">Projects</a>
            <a href="{{ route('dashboard.skills.index') }}" class="nav-link {{ request()->is('dashboard/skills*') ? 'active' : '' }}">Skills</a>
            <a href="{{ route('dashboard.contact.index') }}" class="nav-link {{ request()->is('dashboard/contact*') ? 'active' : '' }}">Contact</a>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="main">
        <div class="header">
            <h1>لوحة التحكم - @yield('title')</h1>
            <div>مرحباً، محمد</div>
        </div>
        <div class="card">
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
