@php
    // The last headline line is filled with this page's own JSON.
    $code = json_encode($projects->map(fn ($p) => Arr::only($p, ['slug', 'summary', 'work', 'stack'])), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $rows = collect(mb_str_split($code, 150))->take(24);
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1080" height="'.($rows->count() * 14).'"><g font-family="ui-monospace,Menlo,Consolas,monospace" font-size="12" font-weight="600" fill="#17184f">'
        .$rows->map(fn ($row, $i) => '<text x="0" y="'.($i * 14 + 11).'" textLength="1080" lengthAdjust="spacingAndGlyphs" xml:space="preserve">'.e($row).'</text>')->implode('')
        .'</g></svg>';
@endphp
<x-layout :$navigation :$jsonUrl>
    <section class="hero">
        <h1>
            @foreach (config('portfolio.headline') as $line)
                <span class="line line-{{ $loop->iteration }}" @if ($loop->last) style="--code: url('data:image/svg+xml;base64,{{ base64_encode($svg) }}')" @endif>{{ $line }}</span>
            @endforeach
        </h1>
        <div class="hero-text">
            <p class="lead">{{ $profile['intro'] }}</p>
            @if ($profile['location'] || $profile['availability'])
                <p class="muted">{{ implode('. ', array_filter([$profile['location'], $profile['availability']])) }}</p>
            @endif
        </div>
    </section>

    <section class="section">
        <h2>Projects</h2>
        <x-project-list :$projects />
    </section>

    <section class="section">
        <h2>Experience</h2>
        <x-experience-list :$experience />
    </section>

    <section class="section">
        <h2>Skills</h2>
        <x-skill-list :$skills />
    </section>

    <section class="section">
        <h2>Contact</h2>
        <x-contact-links :$contact />
    </section>
</x-layout>
