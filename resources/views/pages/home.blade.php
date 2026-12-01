@extends('layouts.app')

@section('title', 'Rxbridge Pharmacy College')
@section('meta_description', 'Rxbridge connects pharmacy admissions, PharmD degree tracks, compounding lab access, residency placement desk, campus housing & registrar, and continuing pharmacy education on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rxbridge<br>Pharmacy College</h1>
        <p>Rxbridge connects pharmacy admissions, PharmD degree tracks, compounding lab access, residency placement desk, campus housing & registrar, and continuing pharmacy education on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a pharmacy admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore pharmacy college programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rxbridge offers Pharmacy Admissions, PharmD Degree Tracks, Compounding Lab Access, Residency Placement Desk, Campus Housing & Registrar, and continuing pharmacy education pathways across Philadelphia, Camden, Wilmington, Cherry Hill & Greater Delaware Valley.</p>
        <div class="grid-3">
            @foreach([
                ['pharmacy-admissions','Pharmacy Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1600&q=80'],
                ['pharmd-degree-tracks','PharmD Degree Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1471864190281-a93a3070b9de?auto=format&fit=crop&w=1600&q=80'],
                ['residency-placement-desk','Residency Placement Desk','Services linked to one timeline.','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Greater Delaware Valley students choose Rxbridge</h2>
        <p class="lede">A pharmacy college that treats admissions, degree programs, specialty services, housing, and lifelong learning as one student record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the student portal before committee review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to degree audits</h3>
                <p>Faculty advisers share the same program map registrars use for clearance.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready student services</h3>
                <p>Wellness, housing, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rxbridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>3,420</strong> Enrolled students</div>
                    <div class="metric"><strong>$8.6M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>186</strong> Admissions in review</div>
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
