@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Xaviercrest offers Mahapalika Marg Skills Diagnostic, Social Science Methods Coaching, Archive Review Block, Fort Quarter Lab Studio, Graduate Mumbai Cohort, and Principal Progress Review across Mumbai, Fort, Dadar, Bandra, South Mumbai & MMR.</p>
        <div class="grid-3">
            @foreach([
                ['mahapalika-marg-skills-diagnostic','Mahapalika Marg Skills Diagnostic','https://images.unsplash.com/photo-1512453979678-79ea88e0a8f0?auto=format&fit=crop&w=1600&q=80'],
                ['social-science-methods-coaching','Social Science Methods Coaching','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['archive-review-block','Archive Review Block','https://images.unsplash.com/photo-1551884170-4ac0a4a63863?auto=format&fit=crop&w=1600&q=80'],
                ['fort-quarter-lab-studio','Fort Quarter Lab Studio','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-mumbai-cohort','Graduate Mumbai Cohort','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['principal-progress-review','Principal Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
