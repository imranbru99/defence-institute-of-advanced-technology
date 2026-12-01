@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Diatspan offers Advanced Systems Skills Diagnostic, Defence Tech Coaching, Research Literature Review Block, Girinagar Lab Studio, Graduate Defence Tech Cohort, and Dean Progress Review across Pune, Girinagar, Dapodi, Khadki & Western Maharashtra.</p>
        <div class="grid-3">
            @foreach([
                ['advanced-systems-skills-diagnostic','Advanced Systems Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['defence-tech-coaching','Defence Tech Coaching','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['research-literature-review-block','Research Literature Review Block','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['girinagar-lab-studio','Girinagar Lab Studio','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-defence-tech-cohort','Graduate Defence Tech Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
