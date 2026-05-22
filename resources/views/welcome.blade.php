@extends('layout.app')

@section('content')

    {{-- iPhone Section --}}
    @include('component.product-card', [
        'layout' => 'center',
        'sectionClass' => 'hero',
        'title' => 'iPhone 17 Pro',
        'subtitle' => 'Built for Apple Intelligence.'
    ])

    {{-- MacBook Section --}}
    @include('component.product-card', [
        'layout' => 'split',
        'sectionClass' => 'mac-section',
        'title' => 'MacBook Pro.',
        'highlight' => 'Mind-blowing.',
        'description' => 'The M5 Pro and M5 Max chips deliver up to 22 hours of battery life and a Neural Engine that’s 2x faster.'
    ])

    {{-- M5 Grid (Keep this unique or make a 'grid' component later) --}}
    <section class="m5-section">
        <div class="section-container">
            <div class="m5-graphic">M5</div>
            <h2 class="headline">A monster win<br> for gaming.</h2>
            <div class="feature-grid">
                <div class="grid-card">
                    <h3>18-Core CPU.</h3>
                    <p class="callout">Handle compilation in Xcode effortlessly.</p>
                </div>
                <div class="grid-card">
                    <h3>40-Core GPU.</h3>
                    <p class="callout">Redefining graphics performance.</p>
                </div>
            </div>
        </div>
    </section>

@endsection