@extends('layouts.app')

@section('title', 'Peakforge Athletics')
@section('meta_description', 'Atlanta sports academy for strength blocks, skill camps, and team bookings — programming, facility slots, and invoices tracked so athletes see progress, not guesswork.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Peakforge<br>Athletics</h1>
        <p>Atlanta sports academy for strength blocks, skill camps, and team bookings — programming, facility slots, and invoices tracked so athletes see progress, not guesswork.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a training assess</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore academy programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peakforge Athletics delivers strength & conditioning, sport skill camps, team bookings, speed & agility, performance testing, and youth foundations across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['strength-conditioning','Strength & Conditioning','Blocks with testing checkpoints.','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80'],
                ['skill-camp','Skill Camp','Roster-capped sport camps.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['team-booking','Team Booking','Private team facility hours.','https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro athletes train at Peakforge</h2>
        <p class="lede">An academy that treats programming, facility time, and gear as one system — not a whiteboard and a forgotten signup sheet.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Blocks with intent</h3>
                <p>Strength cycles and testing days sit on the same athlete card.</p>
            </div>
            <div class="panel">
                <h3>Camps with capacity</h3>
                <p>Skill camps and team slots schedule against real floor space.</p>
            </div>
            <div class="panel">
                <h3>ERP-run operations</h3>
                <p>Sessions, inventory, and invoices share one timeline from assess to season.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Peakforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>128</strong> Active athletes</div>
                    <div class="metric"><strong>$74k</strong> Training pipeline</div>
                    <div class="metric"><strong>14</strong> Camps booked</div>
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
