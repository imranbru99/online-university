@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pixelcampus offers digital admissions, live cohort seminars, async learning modules, learner tech support, credential and badge desks, and stackable certificate pathways across San Jose, Santa Clara, Sunnyvale, Palo Alto & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['digital-admissions','Digital Admissions','https://images.unsplash.com/photo-1541332197800-0d67ad48114c?auto=format&fit=crop&w=1600&q=80'],
                ['live-cohort-seminars','Live Cohort Seminars','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['async-learning-modules','Async Learning Modules','https://images.unsplash.com/photo-1571268908658-916d646f8f63?auto=format&fit=crop&w=1600&q=80'],
                ['learner-tech-support','Learner Tech Support','https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80'],
                ['credentials-badges','Credentials & Badges','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['stackable-certificates','Stackable Certificates','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
