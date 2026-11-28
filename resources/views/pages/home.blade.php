@extends('layouts.app')

@section('title', 'Beatpack Fitness Franchise')
@section('meta_description', 'Territory kits, class formats, and instructor playbooks Nashville franchisees can launch with — royalties, openings, and inventory tracked like a real franchise desk.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Beatpack<br>Fitness Franchise</h1>
        <p>Territory kits, class formats, and instructor playbooks Nashville franchisees can launch with — royalties, openings, and inventory tracked like a real franchise desk.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request franchise info</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See territory kits</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Beatpack licenses group fitness territories, class format packs, instructor academies, launch marketing kits, equipment starter crates, and ongoing royalty ops support.</p>
        <div class="grid-3">
            @foreach([
                ['territory-license','Territory License','Exclusive maps with opening milestones.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['class-format-pack','Class Format Pack','HIIT and strength scripts ready to teach.','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
                ['instructor-academy','Instructor Academy','Certification weekends for new coaches.','https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why owners choose Beatpack</h2>
        <p class="lede">A franchise desk that ships formats, marketing calendars, and ops checklists — not just a logo.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Format-ready classes</h3>
                <p>HIIT, strength, and cardio formats ship with instructor scripts and music notes.</p>
            </div>
            <div class="panel">
                <h3>Territory clarity</h3>
                <p>Maps and exclusivity windows live on the franchise file before deposit.</p>
            </div>
            <div class="panel">
                <h3>ERP-run royalties</h3>
                <p>Openings, kits, and royalty invoices sit next to each location.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Beatpack ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open territories</div>
                    <div class="metric"><strong>$410k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Kit SKUs</div>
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
