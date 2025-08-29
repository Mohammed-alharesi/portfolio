<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Mohammed Profile</title>
    {{-- This line correctly links your CSS file from the 'public' folder --}}
    <link rel="stylesheet" href="{{ asset('css/style_profile.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <section class="main-section">
        <nav>
            <h1><span style="color: #fff;">{{ $profile->name ?? 'Mohammed' }}</span>AiSoft</h1>
            <ul>
                {{-- These links now use Laravel's route helper --}}
                <li><a class="active" href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('projects') }}">Projects</a></li>
                <li><a href="{{ route('skills') }}">Skills</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>

        <div class="hero">
            <div class="hero-info">
                <h1>I'm {{ $profile->name ?? '' }}</h1>
                <h2>I'm a {{ $profile->job_title ?? '' }}</h2>
                <p>{{ $profile->bio ?? '' }}</p>
                <div class="hero-icons">
                    {{-- This now safely links to your CV file in the 'storage' folder --}}
                    @if($profile && $profile->cv_link)
                        <a href="{{ asset('storage/' . $profile->cv_link) }}" class="btn" download>Download CV</a>
                    @else
                        <button class="btn" disabled>Download CV</button>
                    @endif
                    <ul class="ul-icons">
                        @if($profile && $profile->github_icon)
                            <li><a href="{{ $profile->github_icon }}" target="_blank"><i class="bx bxl-github"></i></a></li>
                        @endif
                        @if($profile && $profile->gmail_icon)
                            <li>
                                <a href="mailto:{{ $profile->gmail_icon }}"
                                    onclick="window.open('https://mail.google.com/mail/?view=cm&fs=1&to={{ $profile->gmail_icon }}','_blank'); return false;">
                                    <i class="bx bx-envelope"></i>
                                </a>
                            </li>
                        @endif

                        {{-- @if($profile && $profile->gmail_icon)
                        <li><a href="mailto:{{ $profile->gmail_icon }}"><i class="bx bx-envelope"></i></a></li>
                        @endif --}}

                    </ul>
                </div>
            </div>
            <div class="hero-img">
                {{-- This now safely links to your profile image in the 'storage' folder --}}
                @if($profile && $profile->upload_img)
                    <img src="{{ asset('storage/' . $profile->upload_img) }}" alt="person-img">
                @else
                    {{-- Make sure you have a default image at public/img.png --}}
                    <img src="{{ asset('img.png') }}" alt="person-img">
                @endif
            </div>
        </div>

        <div class="info-sec">
            <div class="info-card">
                <h1>{{ $profile->year_experience ?? '' }}</h1>
                <p>Years of Experience</p>
            </div>
            <div class="info-card">
                <h1>{{ $profile->technical_skills ?? '' }}</h1>
                <p>Technical Skills</p>
            </div>
            <div class="info-card">
                <h1>{{ $profile->complete_projects ?? '' }}</h1>
                <p>Projects Completed</p>
            </div>
            <div class="info-card">
                <h1>{{ $profile->satisfy_client ?? '' }}</h1>
                <p>Satisfied Clients</p>
            </div>
        </div>
    </section>
</body>

</html>