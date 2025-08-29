<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Contact - Mohammed AiSoft</title>
    <link rel="stylesheet" href="{{ asset('css/style_profile.css') }}">
    <link rel="stylesheet" href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'>
</head>
<body>
<section class="main-section">
    <nav>
        <h1><span style="color: #fff;">{{ $profile->name ?? 'Mohammed' }}</span>AiSoft</h1>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('projects') }}">Projects</a></li>
            <li><a href="{{ route('skills') }}">Skills</a></li>
            <li><a class="active" href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="hero">
        <div class="contact-section">
            <h2>Contact Me</h2>

            {{-- This will display the success message after sending --}}
            @if(session('success'))
                <div class="message success" style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- This will display validation errors if any field is missing --}}
            @if ($errors->any())
                <div class="message error" style="background: #fecaca; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- This is the new Laravel form --}}
            <form class="contact-form" action="{{ route('contact.store') }}" method="post">
                @csrf
                <input type="text" name="name" placeholder="Your Name" required value="{{ old('name') }}">
                <input type="email" name="email" placeholder="Your Email" required value="{{ old('email') }}">
                <textarea name="message" rows="5" placeholder="Your Message" required>{{ old('message') }}</textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>
</body>
</html>
