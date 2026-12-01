@extends('layouts.app')

@section('title', 'Pixelcampus Online University')
@section('meta_description', 'Pixelcampus connects digital admissions, live cohort seminars, async module libraries, tech support, credential desks, and stackable certificates on one ERP — so login issues, instructor feedback, and invoices stop living in separate tickets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pixelcampus<br>Online University</h1>
        <p>Pixelcampus connects digital admissions, live cohort seminars, async module libraries, tech support, credential desks, and stackable certificates on one ERP — so login issues, instructor feedback, and invoices stop living in separate tickets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Apply for online admission</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse live cohort calendars</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pixelcampus offers digital admissions, live cohort seminars, async learning modules, learner tech support, credential and badge desks, and stackable certificate pathways across San Jose, Santa Clara, Sunnyvale, Palo Alto & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['digital-admissions','Digital Admissions','Online apps with ID verification.','https://images.unsplash.com/photo-1541332197800-0d67ad48114c?auto=format&fit=crop&w=1600&q=80'],
                ['live-cohort-seminars','Live Cohort Seminars','Scheduled seminars with attendance.','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['learner-tech-support','Learner Tech Support','LMS and device help desks.','https://images.unsplash.com/photo-1571268908658-916d646f8f63?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Silicon Valley learners choose Pixelcampus</h2>
        <p class="lede">An online university that treats digital admissions, live cohorts, async modules, tech support, credentials, and stackable certs as one learner record — not six disconnected apps.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Live cohorts with ERP attendance</h3>
                <p>Seminar rosters and breakout rooms log participation credits registrars can audit.</p>
            </div>
            <div class="panel">
                <h3>Async modules with shared rubrics</h3>
                <p>Instructors and credential desks read the same competency map.</p>
            </div>
            <div class="panel">
                <h3>Tech support tied to learner profiles</h3>
                <p>LMS access, proctor plugins, and device checks reference one timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pixelcampus ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26,910</strong> Online learners</div>
                    <div class="metric"><strong>$52.6M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>1,840</strong> Live seats this week</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
