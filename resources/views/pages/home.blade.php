@extends('layouts.app')

@section('title', 'Kernelcrest Popcorn Co')
@section('meta_description', 'Butter-kettle classics, spicy chile batches, and gift tins for Austin parties — retail scoop shop energy with ERP-tracked wholesale and catering runs.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kernelcrest<br>Popcorn Co</h1>
        <p>Butter-kettle classics, spicy chile batches, and gift tins for Austin parties — retail scoop shop energy with ERP-tracked wholesale and catering runs.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order catering tins</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See popcorn services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kernelcrest runs gourmet scoop retail, catering tins, flavor R&D, wholesale bags, event carts, and corporate gift programs across Austin.</p>
        <div class="grid-3">
            @foreach([
                ['scoop-shop-retail','Scoop Shop Retail','Kettle-fresh flavors for walk-ins.','https://images.unsplash.com/photo-1578849278619-e73505e9610f?auto=format&fit=crop&w=1600&q=80'],
                ['catering-tins','Catering Tins','Party and set catering with drop windows.','https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-bags','Wholesale Bags','Bulk bags for cafes and retailers.','https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Kernelcrest</h2>
        <p class="lede">Austin popcorn ops who treat flavor batches, tin inventory, and event drop-offs as one kitchen system.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Kettle-fresh batches</h3>
                <p>Same-day pops for retail and catering so crunch stays loud.</p>
            </div>
            <div class="panel">
                <h3>Tin + wholesale SKUs</h3>
                <p>Gift tins and bulk bags share stock counts with the shop floor.</p>
            </div>
            <div class="panel">
                <h3>ERP-run events</h3>
                <p>Orders, invoices, and delivery windows live in one Filament board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kernelcrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open orders</div>
                    <div class="metric"><strong>$38k</strong> Pipeline</div>
                    <div class="metric"><strong>96</strong> Tin SKUs</div>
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
