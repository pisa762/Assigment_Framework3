@extends('layout.app')

@section('content')
<!-- Cinematic Hero: Focus on the Glass and Metal -->
<section class="product-hero-dark">
    <div class="section-container">
        <div class="hero-content">
            <h1 class="headline-reveal">iPhone 17 Pro</h1>
            <p class="subhead-gradient">Titanium. Beyond Pro.</p>
            
            <div class="cta-links">
                <a href="#" class="buy-button">Buy now</a>
                <span class="price-tag">From $999 or $41.62/mo.</span>
            </div>
        </div>

        <div class="hardware-showcase">
            <!-- Representing the phone with CSS or a clean PNG -->
            <div class="iphone-pro-chassis">
                <div class="screen-glow"></div>
            </div>
        </div>
    </div>
</section>

<!-- The "Bento" Spec Grid -->
<section class="bento-specs">
    <div class="section-container">
        <div class="bento-grid">
            <!-- Feature 1: The Chip -->
            <div class="bento-item wide dark-glass">
                <div class="bento-info">
                    <h3>A18 Pro Chip</h3>
                    <p>The first 3-nanometer chip in the industry.</p>
                </div>
                <div class="chip-visual">A18</div>
            </div>

            <!-- Feature 2: Camera -->
            <div class="bento-item tall camera-focus">
                <div class="bento-info">
                    <h3>48MP Main Camera</h3>
                    <p>Details you won't believe.</p>
                </div>
            </div>

            <!-- Feature 3: Material -->
            <div class="bento-item titanium-texture">
                <div class="bento-info">
                    <h3>Grade 5 Titanium</h3>
                    <p>Same alloy used in spacecraft.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection