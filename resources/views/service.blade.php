@extends('layout.app')

@section('content')

<style>
    .service-section { 
        background: #000; 
        color: #fff; 
        padding: 100px 20px; 
    }
    
    .service-section h2 {
        text-align: center;
        font-size: 48px;
        margin-bottom: 60px;
        font-weight: 600;
    }
    
    .service-grid { 
        max-width: 1100px; 
        margin: 0 auto; 
        display: grid; 
        grid-template-columns: repeat(3, 1fr); 
        gap: 20px; 
    }
    
    .card { 
        background: #161617; 
        padding: 40px; 
        border-radius: 30px; 
        text-align: left;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        background: rgba(255,255,255,0.08);
        border-radius: 18px;
        font-size: 26px;
        margin-bottom: 24px;
    }
    
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(255,255,255,0.1);
    }
    
    .card h3 { 
        font-size: 24px; 
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .card p {
        color: #a1a1a6;
        font-size: 16px;
        line-height: 1.5;
    }

    .card-link {
        margin-top: 26px;
        display: inline-block;
        color: #7f9cff;
        font-size: 15px;
        font-weight: 500;
    }
    
    .info-bar { 
        margin-top: 50px; 
        color: #86868b; 
        text-align: center; 
        font-size: 14px;
        padding-top: 40px;
        border-top: 1px solid #333;
    }
    
    @media (max-width: 768px) {
        .service-grid { 
            grid-template-columns: 1fr;
        }
        
        .service-section h2 {
            font-size: 32px;
        }
    }
</style>

<section class="service-section">
    <h2>{{ $serv }}</h2>
    <div class="service-grid">
        @include('component.service-card', [
            'icon' => '☁️',
            'title' => 'iCloud+',
            'description' => 'Premium storage and privacy features to keep your data secure and accessible.',
            'linkText' => 'Learn more >'
        ])
        @include('component.service-card', [
            'icon' => '🎧',
            'title' => 'Apple Music',
            'description' => '100 million songs. Spatial Audio. Lossless quality for the perfect listening experience.',
            'linkText' => 'Learn more >'
        ])
        @include('component.service-card', [
            'icon' => '📺',
            'title' => 'Apple TV+',
            'description' => 'Award-winning originals, documentaries, and films to entertain the whole family.',
            'linkText' => 'Learn more >'
        ])
    </div>
    <div class="info-bar">
        Need help? {{ $info }}
    </div>
</section>

@endsection