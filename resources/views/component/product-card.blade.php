<!-- resources/views/component/product-card.blade.php -->
<section class="{{ $sectionClass }}">
    <div class="section-container">
        @if($layout === 'center')
            <!-- Center Layout (iPhone Style) -->
            <h1 class="headline">{{ $title }}</h1>
            <p class="subhead">{{ $subtitle }}</p>
            <div class="cta-links">
                <a href="{{ $learnMore ?? '#' }}">Learn more ></a>
                <a href="{{ $buy ?? '#' }}">Buy ></a>
            </div>
            
            <div style="display: flex; justify-content: center;">
                <div class="iphone-frame">
                    <div class="iphone-screen">
                        <div class="dynamic-island"></div>
                    </div>
                </div>
            </div>

        @elseif($layout === 'split')
            <!-- Side-by-Side Layout (MacBook Style) -->
            <div class="mac-flow">
                <div class="macbook-frame">
                    <div class="macbook-screen"></div>
                    <div class="macbook-base"></div>
                </div>
                
                <div class="mac-text">
                    <h2 class="feature-head">{{ $title }}</h2>
                    @if(isset($highlight))
                        <h2 class="feature-head highlight-blue">{{ $highlight }}</h2>
                    @endif
                    <p class="callout">{{ $description }}</p>
                    <div class="cta-links" style="font-size: 17px; margin-top: 15px;">
                        <a href="{{ $learnMore ?? '#' }}">Learn more ></a>
                        <a href="{{ $buy ?? '#' }}">Buy ></a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>