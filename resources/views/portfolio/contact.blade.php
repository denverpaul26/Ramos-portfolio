@extends('layouts.contacts')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>

</section>

<!-- About Section -->

<section id="about" class="section bg-success-subtle">
    <div class="container">
        <h2 class="section-title text-dark">About Me</h2>
        @if (!empty($portfolio['experience']))
            @foreach ($portfolio['experience'] as $exp)
                <div class="mb-2">
                    <h4>{{ $exp['position'] }} at {{ $exp['company'] }} {{ $exp['period'] }}</h4>
                    <p>{{ $exp['description'] }}</p>
                </div>
            @endforeach
        @endif

        <h3 class="mt-3">Skills</h3>
        <div class="mt-3">
            @foreach ($portfolio['skills'] as $skill)
                <span class="skill-tag">{{ $skill }}</span>
            @endforeach
        </div>
    </div>
</section>

<!-- Projects Section -->

<section id="projects" class="section bg-warning-subtle">
    <div class="container">
        <h2 class="section-title">My Projects</h2>
        <div class="row">
            @foreach ($portfolio['projects'] as $project)
                <div class="col-md-6">
                    <div class="card project-card">
                        <img src="{{ $project['image'] }}" class="card-img-top" alt="{{ $project['title'] }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $project['title'] }}</h5>
                            <p class="card-text">{{ $project['description'] }}</p>
                            <p>
                                <strong>Technologies:</strong><br>
                                @foreach ($project['technologies'] as $tech)
                                    <span class="skill-tag">{{ $tech }}</span>
                                @endforeach
                            </p>
                            <a href="{{ $project['demo_url'] }}" class="btn btn-primary" target="_blank">Live Demo</a>
                            <a href="{{ $project['github_url'] }}" class="btn btn-outline-secondary" target="_blank">GitHub</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Section -->

<section id="contact" class="section bg-danger-subtle">
    <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        <ul class="list-unstyled">
            <li><strong>Email:</strong> <a href="mailto:{{ $portfolio['email'] }}">{{ $portfolio['email'] }}</a></li>
            <li><strong>Phone:</strong> <a href="tel:{{ $portfolio['phone'] }}">{{ $portfolio['phone'] }}</a></li>
            <li><strong>Location:</strong> {{ $portfolio['location'] }}</li>
        </ul>
    </div>
</section>

@endsection