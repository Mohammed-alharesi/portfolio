<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Mohammed Profile - Projects</title>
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
            <li><a class="active" href="{{ route('projects') }}">Projects</a></li>
            <li><a href="{{ route('skills') }}">Skills</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="projects-section">
        <h2>My Projects</h2>
        <div class="projects-cards">

            @forelse($projects as $project)
                <div class="project-card">
                    <h3>{{ $project->projects_name }}</h3>
                    <p>{{ $project->projects_detail }}</p>


                    @if($project->projects_link)
                        <a href="{{ $project->projects_link }}" target="_blank" class="project-btn">View Project</a>
                    @endif
                </div>
            @empty

                <p style="color: #fff;">No projects found.</p>
            @endforelse

        </div>
    </div>
</section>
</body>
</html>
