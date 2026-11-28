@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Veilstrip handles asbestos removal, lead paint abatement, encapsulation, floor tile/mastic work, pipe insulation strip, and clearance support coordination across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['asbestos-removal','Asbestos Removal','https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80'],
                ['lead-paint-abatement','Lead Paint Abatement','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['encapsulation','Encapsulation','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
                ['floor-tile-mastic','Floor Tile / Mastic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['pipe-insulation-strip','Pipe Insulation Strip','https://images.unsplash.com/photo-1581092795360-fd1ca04f0952?auto=format&fit=crop&w=1600&q=80'],
                ['clearance-support','Clearance Support','https://images.unsplash.com/photo-1513828583688-c5266147eacb?auto=format&fit=crop&w=1600&q=80'],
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
