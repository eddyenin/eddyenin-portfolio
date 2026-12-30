<x-layout title="Achievements" :$navigation :$jsonUrl>
    <h1 class="page-title">Achievements</h1>
    @foreach ($achievements as $item)
        <article class="entry">
            <h2>{{ $item['title'] }}</h2>
            <div>
                <p>{{ $item['issuer'] }}, {{ $item['year'] }}</p>
                @if ($item['url'] ?? null)
                    <p><a href="{{ $item['url'] }}" rel="noopener">View certificate</a></p>
                @endif
            </div>
        </article>
    @endforeach
</x-layout>
