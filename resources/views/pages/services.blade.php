@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Yogawell offers Asana Readiness Diagnostic, Anatomy & Alignment Coaching, Yoga Philosophy Literacy Block, Lakshman Jhula Practice Lab, Yoga Teacher Trainee Cohort, and Lead Teacher Progress Review across Rishikesh, Tapovan, Ram Jhula, Swarg Ashram & Uttarakhand.</p>
        <div class="grid-3">
            @foreach([
                ['asana-readiness-diagnostic','Asana Readiness Diagnostic','https://images.unsplash.com/photo-1544367567102-4d4e2b1e2f4c?auto=format&fit=crop&w=1600&q=80'],
                ['anatomy-alignment-coaching','Anatomy & Alignment Coaching','https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80'],
                ['yoga-philosophy-literacy-block','Yoga Philosophy Literacy Block','https://images.unsplash.com/photo-1528318291006-159abbc3ba0e?auto=format&fit=crop&w=1600&q=80'],
                ['lakshman-jhula-practice-lab','Lakshman Jhula Practice Lab','https://images.unsplash.com/photo-1508679257865-06b81594d49d?auto=format&fit=crop&w=1600&q=80'],
                ['yoga-teacher-trainee-cohort','Yoga Teacher Trainee Cohort','https://images.unsplash.com/photo-1593811160234-141fe440d128?auto=format&fit=crop&w=1600&q=80'],
                ['lead-teacher-progress-review','Lead Teacher Progress Review','https://images.unsplash.com/photo-1512621061962-b46156435c54?auto=format&fit=crop&w=1600&q=80'],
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
