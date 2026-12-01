@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rxbridge offers Pharmacy Admissions, PharmD Degree Tracks, Compounding Lab Access, Residency Placement Desk, Campus Housing & Registrar, and continuing pharmacy education pathways across Philadelphia, Camden, Wilmington, Cherry Hill & Greater Delaware Valley.</p>
        <div class="grid-3">
            @foreach([
                ['pharmacy-admissions','Pharmacy Admissions','https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1600&q=80'],
                ['pharmd-degree-tracks','PharmD Degree Tracks','https://images.unsplash.com/photo-1471864190281-a93a3070b9de?auto=format&fit=crop&w=1600&q=80'],
                ['compounding-lab-access','Compounding Lab Access','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['residency-placement-desk','Residency Placement Desk','https://images.unsplash.com/photo-1532186647961-855e7280c79f?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-pharmacy-education','Continuing Pharmacy Education','https://images.unsplash.com/photo-1582719471381-6f2b77c16732?auto=format&fit=crop&w=1600&q=80'],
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
