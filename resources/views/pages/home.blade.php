@extends('layouts.app')

@section('title', 'Veilstrip Abatement')
@section('meta_description', 'Chicago abatement crews who build containment first, remove ACM and lead hazards with logged PPE, and keep clearance paperwork on the job — not in a truck glovebox.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Veilstrip<br>Abatement</h1>
        <p>Chicago abatement crews who build containment first, remove ACM and lead hazards with logged PPE, and keep clearance paperwork on the job — not in a truck glovebox.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an abatement consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse abatement services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Veilstrip handles asbestos removal, lead paint abatement, encapsulation, floor tile/mastic work, pipe insulation strip, and clearance support coordination across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['asbestos-removal','Asbestos Removal','Containment-first ACM removal with waste logs.','https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80'],
                ['lead-paint-abatement','Lead Paint Abatement','Lead-safe practices for renovations.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['encapsulation','Encapsulation','Documented encapsulant when removal is not required.','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicagoland trusts Veilstrip</h2>
        <p class="lede">Abatement teams who treat negative air, waste manifests, and clearance windows as one documented system.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Containment before cut</h3>
                <p>Critical barriers and negative air notes land on the job before disturbance.</p>
            </div>
            <div class="panel">
                <h3>Waste chain logged</h3>
                <p>Bag-out and manifest references stay attached to the ERP record.</p>
            </div>
            <div class="panel">
                <h3>Clearance-ready files</h3>
                <p>Owners and GCs get photo timelines without chasing texts.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Veilstrip ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active containments</div>
                    <div class="metric"><strong>$268k</strong> Abatement pipeline</div>
                    <div class="metric"><strong>48</strong> PPE SKUs</div>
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
