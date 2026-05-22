@extends('layout.app')

@section('content')

<style>
    :root {
        --bg-light: #f5f5f7;
        --text-dark: #1d1d1f;
        --text-gray: #6e6e73;
        --accent-blue: #0066cc;
    }

    /* Contact Hero */
    .contact-header {
        padding: 120px 20px 60px;
        text-align: center;
        background-color: var(--bg-light);
    }

    .contact-header h1 {
        font-size: 48px;
        font-weight: 600;
        letter-spacing: -0.015em;
        color: #000;
    }

    .contact-header p {
        font-size: 21px;
        color: var(--text-gray);
        margin-top: 10px;
    }

    /* Support Grid */
    .support-container {
        max-width: 1000px;
        margin: -40px auto 100px;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .support-card {
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-decoration: none;
        color: inherit;
    }

    .support-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    /* Pure CSS Icons */
    .icon-circle {
        width: 56px;
        height: 56px;
        background: var(--bg-light);
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .support-card h3 {
        font-size: 21px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .support-card p {
        font-size: 14px;
        color: var(--text-gray);
        margin-bottom: 20px;
    }

    .support-card .link {
        color: var(--accent-blue);
        font-size: 17px;
        font-weight: 400;
    }

    /* Direct Contact Bar */
    .email-bar {
        text-align: center;
        padding: 80px 20px;
        border-top: 1px solid #d2d2d7;
    }

    .email-bar h2 { font-size: 32px; margin-bottom: 10px; }
    .email-address {
        font-size: 24px;
        color: var(--accent-blue);
        text-decoration: none;
        font-weight: 300;
    }

    @media (max-width: 768px) {
        .contact-header h1 { font-size: 32px; }
        .support-container { grid-template-columns: 1fr; margin-top: 20px; }
    }
</style>

<header class="contact-header">
        <div class="header-content">
            <h1>{{ $contact }}</h1>
            <p>Tell us what’s happening and we’ll find the best solution for you.</p>
        </div>
    </header>

    <main class="support-container">
        @include('component.support-card', [
            'icon' => '✉️',
            'title' => 'Email Support',
            'description' => 'Direct communication for project inquiries and collaboration.',
            'linkText' => 'Send an email >',
            'linkUrl' => 'mailto:pisethpisa@gmail.com'
        ])

        @include('component.support-card', [
            'icon' => '📱',
            'title' => 'Community Support',
            'description' => 'Join the conversation on our forums and get advice from experts.',
            'linkText' => 'Visit the community >',
            'linkUrl' => '#'
        ])

        @include('component.support-card', [
            'icon' => '🛠️',
            'title' => 'Repairs',
            'description' => 'Check the status of a repair or start a new request for your hardware.',
            'linkText' => 'Start a repair >',
            'linkUrl' => '#'
        ])
    </main>

    <section class="email-bar">
        <h2>Prefer to write?</h2>
        <p style="color: var(--text-gray); margin-bottom: 15px;">Our dedicated support team is ready to assist you.</p>
        <a href="mailto:pisethpisa@gmail.com" class="email-address">pisethpisa@gmail.com</a>
    </section>

@endsection