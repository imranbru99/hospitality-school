@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hostwell offers Hospitality Admissions, Hospitality Degree Programs, Hotel Operations Practicum, Event Operations Desk, Campus Housing & Registrar, and continuing hospitality education pathways across Orlando, Winter Park, Kissimmee, Lake Nona & Central Florida.</p>
        <div class="grid-3">
            @foreach([
                ['hospitality-admissions','Hospitality Admissions','https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80'],
                ['hospitality-degree-programs','Hospitality Degree Programs','https://images.unsplash.com/photo-1520250497591-112f2c40a5f4?auto=format&fit=crop&w=1600&q=80'],
                ['hotel-operations-practicum','Hotel Operations Practicum','https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1600&q=80'],
                ['event-operations-desk','Event Operations Desk','https://images.unsplash.com/photo-1551884170-09fb9a1294b6?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1564501042542-61c0a69dc914?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-hospitality-education','Continuing Hospitality Education','https://images.unsplash.com/photo-1540555700478-4be2f92eb8e7?auto=format&fit=crop&w=1600&q=80'],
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
