<div class="card">
    <div class="card-icon">{{ $icon }}</div>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
    @if(isset($linkText))
        <p class="card-link">{{ $linkText }}</p>
    @endif
</div>
