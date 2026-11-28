@extends('layouts.app')

@section('title', 'Calmreed Day Spa')
@section('meta_description', 'Scottsdale massage, facials, and day rituals with preference notes on every visit — quiet rooms, desert-aware hydration, and bookings that protect your reset time.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Calmreed<br>Day Spa</h1>
        <p>Scottsdale massage, facials, and day rituals with preference notes on every visit — quiet rooms, desert-aware hydration, and bookings that protect your reset time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a spa visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore spa services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Calmreed offers Swedish and deep-tissue massage, custom facials, body wraps, couples suites, and half-day spa packages across Scottsdale and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['swedish-massage','Swedish Massage','Pressure notes saved for every return.','https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80'],
                ['custom-facial','Custom Facial','Desert-aware skin rituals.','https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1600&q=80'],
                ['half-day-package','Half-Day Package','Massage + facial with real rest buffers.','https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Scottsdale returns to Calmreed</h2>
        <p class="lede">Therapists who treat pressure maps, skin notes, and room timing as sacred — stored for the next visit.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Preference memory</h3>
                <p>Pressure, scent, and skin notes follow you — not a clipboard guess.</p>
            </div>
            <div class="panel">
                <h3>Protected time</h3>
                <p>Rooms are buffered so your session is not cut short by overbooking.</p>
            </div>
            <div class="panel">
                <h3>Ops clarity</h3>
                <p>Retail, suites, and invoices run in Filament for a calm front desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Calmreed ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open bookings</div>
                    <div class="metric"><strong>$74k</strong> Month book</div>
                    <div class="metric"><strong>128</strong> Retail SKUs</div>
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
