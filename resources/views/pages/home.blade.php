@extends('layouts.app')

@section('title', 'Rotorvista Helicopter Tours')
@section('meta_description', 'Las Vegas helicopter tours with pad boards, canyon windows, and pilot holds on one chart - not a spreadsheet that loses the next rotor call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rotorvista<br>Helicopter Tours</h1>
        <p>Las Vegas helicopter tours with pad boards, canyon windows, and pilot holds on one chart - not a spreadsheet that loses the next rotor call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a helicopter tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse aerial services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rotorvista provides heli briefs, pad desks, canyon stacks, flight itineraries, kit routing, and flight-week support for Las Vegas and Grand Canyon helicopter guests.</p>
        <div class="grid-3">
            @foreach([
                ['helicopter-tour-brief','Helicopter Tour Brief','Dates and party size captured first.','https://images.unsplash.com/photo-1556388158-158ea268813b?auto=format&fit=crop&w=1600&q=80'],
                ['pad-desk','Pad Desk','Slots before canyon stacks.','https://images.unsplash.com/photo-1540962351504-03099fad2af1?auto=format&fit=crop&w=1600&q=80'],
                ['canyon-stack','Canyon Stack','Grand Canyon legs with pilots.','https://images.unsplash.com/photo-1488086688856-bbdf655b20c5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Las Vegas guests choose Rotorvista</h2>
        <p class="lede">A helicopter tour operator that treats pads, routes, and weather holds as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pad boards that stick</h3>
                <p>Route notes and weight limits live with the booking.</p>
            </div>
            <div class="panel">
                <h3>Weather holds that do not drift</h3>
                <p>Pilot briefing sits beside deposit dates.</p>
            </div>
            <div class="panel">
                <h3>ERP-run aerial ops</h3>
                <p>Flights, kit inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rotorvista ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Flights in pipeline</div>
                    <div class="metric"><strong>$712k</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open brief slots</div>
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
