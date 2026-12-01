@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mcteridge offers Signal Systems Skills Diagnostic, Telecom Methods Coaching, Communications Review Block, MCTE Lab Studio, Graduate Telecom Cohort, and Commandant Progress Review across Mhow, Indore, Dewas, Ujjain & Malwa Region.</p>
        <div class="grid-3">
            @foreach([
                ['signal-systems-skills-diagnostic','Signal Systems Skills Diagnostic','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['telecom-methods-coaching','Telecom Methods Coaching','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['communications-review-block','Communications Review Block','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['mcte-lab-studio','MCTE Lab Studio','https://images.unsplash.com/photo-1484313111201-164be2a2a851?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-telecom-cohort','Graduate Telecom Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['commandant-progress-review','Commandant Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
