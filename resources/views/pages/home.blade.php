@extends('layouts.app')

@section('title', 'Archivane Heritage Tours')
@section('meta_description', 'Boston heritage weeks with curator notes, site permits, and walking-route boards — so every cultural tour file is ready before the first museum morning.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Archivane<br>Heritage Tours</h1>
        <p>Boston heritage weeks with curator notes, site permits, and walking-route boards — so every cultural tour file is ready before the first museum morning.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a heritage tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse cultural tours</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Archivane designs historic district walking tours, museum curator mornings, architectural heritage days, university archive visits, culinary heritage evenings, and private scholarly itineraries across New England.</p>
        <div class="grid-3">
            @foreach([
                ['historic-district-walking','Historic District Walking Tour','Neighborhood routes with permit timing.','https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1600&q=80'],
                ['museum-curator-morning','Museum Curator Morning','Curator-led gallery sessions.','https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1600&q=80'],
                ['architectural-heritage-day','Architectural Heritage Day','Façade and interior study walks.','https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why New England books Archivane</h2>
        <p class="lede">A heritage tour desk that treats permits, curator briefs, and walking routes as one ops board — not a pile of printed pamphlets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Site permits early</h3>
                <p>Timed entries live on the tour job.</p>
            </div>
            <div class="panel">
                <h3>Curator notes attached</h3>
                <p>Context sheets beat improvising at the gate.</p>
            </div>
            <div class="panel">
                <h3>ERP-run heritage weeks</h3>
                <p>Deposits, audio kits, and invoices share one file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Archivane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Tours this week</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Permits open</div>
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
