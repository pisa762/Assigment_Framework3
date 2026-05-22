<div class="support-card">
    <div class="icon-circle">{{ $icon }}</div>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
    @if(isset($linkUrl))
        <a href="{{ $linkUrl }}" class="link">{{ $linkText }}</a>
    @else
        <span class="link">{{ $linkText }}</span>
    @endif
</div>
