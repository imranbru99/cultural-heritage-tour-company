@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Archivane designs historic district walking tours, museum curator mornings, architectural heritage days, university archive visits, culinary heritage evenings, and private scholarly itineraries across New England.</p>
        <div class="grid-3">
            @foreach([
                ['historic-district-walking','Historic District Walking Tour','https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1600&q=80'],
                ['museum-curator-morning','Museum Curator Morning','https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1600&q=80'],
                ['architectural-heritage-day','Architectural Heritage Day','https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=1600&q=80'],
                ['university-archive-visit','University Archive Visit','https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1600&q=80'],
                ['culinary-heritage-evening','Culinary Heritage Evening','https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1600&q=80'],
                ['private-scholarly-itinerary','Private Scholarly Itinerary','https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1600&q=80'],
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
