<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>About - Mohammed AiSoft</title>
    <link rel="stylesheet" href="{{ asset('css/style_profile.css') }}">
    <link rel="stylesheet" href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'>
</head>
<body>

<section class="main-section">
    <nav>
        <h1><span style="color: #fff;">{{ $about->name ?? 'Mohammed' }}</span>AiSoft</h1>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a class="active" href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('projects') }}">Projects</a></li>
            <li><a href="{{ route('skills') }}">Skills</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>
    <div class="hero">
        <div class="hero-info-about">
            <h1>About Me</h1>
            <h1 style="color:#ffffff">I'm {{ $about->name ?? '' }}</h1>

            <h2>{{ $about->job_title ?? '' }}</h2>
            <p>

                {!! nl2br(e($about->bio ?? '')) !!}
            </p>
        </div>
    </div>
</section>
</body>
</html>
