@props(['title'])
<section class="section">
    <h2>{{ $title }}</h2>
    <div class="section-body">{{ $slot }}</div>
</section>
