@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rotorvista provides heli briefs, pad desks, canyon stacks, flight itineraries, kit routing, and flight-week support for Las Vegas and Grand Canyon helicopter guests.</p>
        <div class="grid-3">
            @foreach([
                ['helicopter-tour-brief','Helicopter Tour Brief','https://images.unsplash.com/photo-1556388158-158ea268813b?auto=format&fit=crop&w=1600&q=80'],
                ['pad-desk','Pad Desk','https://images.unsplash.com/photo-1540962351504-03099fad2af1?auto=format&fit=crop&w=1600&q=80'],
                ['canyon-stack','Canyon Stack','https://images.unsplash.com/photo-1488086688856-bbdf655b20c5?auto=format&fit=crop&w=1600&q=80'],
                ['flight-itinerary','Flight Itinerary','https://images.unsplash.com/photo-1436491867336-4411176ae2e2?auto=format&fit=crop&w=1600&q=80'],
                ['heli-kit-routing','Heli-Kit Routing','https://images.unsplash.com/photo-1529070538774-18480cc96f47?auto=format&fit=crop&w=1600&q=80'],
                ['flight-week-support','Flight-Week Support','https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1600&q=80'],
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
