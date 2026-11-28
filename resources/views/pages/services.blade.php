@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kernelcrest runs gourmet scoop retail, catering tins, flavor R&D, wholesale bags, event carts, and corporate gift programs across Austin.</p>
        <div class="grid-3">
            @foreach([
                ['scoop-shop-retail','Scoop Shop Retail','https://images.unsplash.com/photo-1578849278619-e73505e9610f?auto=format&fit=crop&w=1600&q=80'],
                ['catering-tins','Catering Tins','https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-bags','Wholesale Bags','https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=1600&q=80'],
                ['event-cart','Event Cart Service','https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-gifts','Corporate Gift Programs','https://images.unsplash.com/photo-1599493340177-e9b18747238c?auto=format&fit=crop&w=1600&q=80'],
                ['flavor-rd-batch','Flavor R&D Batch','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80'],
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
