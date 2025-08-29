<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Mohammed Profile - Skills</title>
    <link rel="stylesheet" href="{{ asset('css/style_profile.css') }}">
    <link rel="stylesheet" href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'>
</head>
<body>
<section class="main-section">
    <nav>
        <h1><span style="color: #fff;">Mohammed</span>AiSoft</h1>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('projects') }}">Projects</a></li>
            <li><a class="active" href="{{ route('skills') }}">Skills</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="hero-skills">
    <div class="hero-info-skills">
        <h2>My Skills</h2>
    </div>
</div>

<div class="skills-cards">

    {{-- This Blade loop displays each skill --}}
    @forelse($skills as $skill)
        <div class="skill-card">
            @if($skill->skills_icon === 'laravel')
                {{-- Display Laravel logo as image --}}
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" 
                     alt="Laravel" width="30" height="30">
            @else
                {{-- Display regular Boxicon --}}
                <i class='bx {{ $skill->skills_icon }}'></i>
            @endif

            <span>{{ $skill->skills_name }}</span>
        </div>
    @empty
        <p style="color: #fff;">No skills found.</p>
    @endforelse

</div>

</section>
</body>
</html>
