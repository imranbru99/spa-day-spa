@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Calmreed offers Swedish and deep-tissue massage, custom facials, body wraps, couples suites, and half-day spa packages across Scottsdale and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['swedish-massage','Swedish Massage','https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80'],
                ['deep-tissue-massage','Deep Tissue Massage','https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1600&q=80'],
                ['custom-facial','Custom Facial','https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80'],
                ['body-wrap','Body Wrap','https://images.unsplash.com/photo-1570172619604-71b6a2a9c4d3?auto=format&fit=crop&w=1600&q=80'],
                ['couples-suite','Couples Suite','https://images.unsplash.com/photo-1600334089648-b0d9d70cba26?auto=format&fit=crop&w=1600&q=80'],
                ['half-day-package','Half-Day Package','https://images.unsplash.com/photo-1596178060810-72660ee8d1c0?auto=format&fit=crop&w=1600&q=80'],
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
