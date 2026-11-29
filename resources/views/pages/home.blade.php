@extends('layouts.app')

@section('title', 'Spectrapaw Animal Diagnostics')
@section('meta_description', 'Phoenix veterinary reference lab — accession tracking, chemistry and histopathology panels, and STAT courier windows that clinics can follow on one board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Spectrapaw<br>Animal Diagnostics</h1>
        <p>Phoenix veterinary reference lab — accession tracking, chemistry and histopathology panels, and STAT courier windows that clinics can follow on one board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Open a clinic account</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse lab panels</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Spectrapaw runs clinical chemistry, hematology, histopathology, cytology, infectious disease PCR, and STAT courier panels for Phoenix-area veterinary clinics.</p>
        <div class="grid-3">
            @foreach([
                ['clinical-chemistry','Clinical Chemistry Panel','Accession-tracked chem with TAT notes.','https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80'],
                ['histopathology','Histopathology','Blocks, slides, and pathologist reports.','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['stat-courier-panel','STAT Courier Panel','Same-day pickup windows.','https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Valley clinics choose Spectrapaw</h2>
        <p class="lede">A diagnostic lab that treats accessions, TAT, and courier routes as one pipeline — not a fax pile and a mystery fridge.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Accession IDs that stick</h3>
                <p>Every sample links to clinic, patient, and panel.</p>
            </div>
            <div class="panel">
                <h3>Turnaround boards</h3>
                <p>STAT vs routine windows visible to referring desks.</p>
            </div>
            <div class="panel">
                <h3>ERP-run courier days</h3>
                <p>Pickups, invoices, and reagent stock share one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Spectrapaw ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>310</strong> Accessions today</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Courier stops</div>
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
