@props(['title', 'aside' => null])
<section class="section">
    <div class="section-head">
        <h2>{{ $title }}</h2>
        {{ $aside }}
    </div>
    <div class="section-body">{{ $slot }}</div>
</section>
