@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ashokawell offers Liberal Arts Skills Diagnostic, Interdisciplinary Methods Coaching, Seminar Source Review Block, RGEC Lab Studio, Graduate Liberal Arts Cohort, and Faculty Progress Review across Sonipat, Delhi NCR, Gurugram, Panipat & Haryana NCR.</p>
        <div class="grid-3">
            @foreach([
                ['liberal-arts-skills-diagnostic','Liberal Arts Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['interdisciplinary-methods-coaching','Interdisciplinary Methods Coaching','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['seminar-source-review-block','Seminar Source Review Block','https://images.unsplash.com/photo-1551884170-4ac0a4a63863?auto=format&fit=crop&w=1600&q=80'],
                ['rgec-lab-studio','RGEC Lab Studio','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-liberal-arts-cohort','Graduate Liberal Arts Cohort','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1576678922294-8b40e3331ce7?auto=format&fit=crop&w=1600&q=80'],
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
