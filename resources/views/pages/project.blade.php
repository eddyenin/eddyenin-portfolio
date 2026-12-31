<x-layout :title="$project['title']" :description="$project['summary']" :$navigation :$jsonUrl>
    <h1 class="page-title">{{ $project['title'] }}</h1>
    <p class="lead">{{ $project['summary'] }}</p>

    @if ($project['url'])
        <p class="actions">
            <a class="button" href="{{ $project['url'] }}" target="_blank" rel="noopener">Visit live site</a>
        </p>
    @endif

    @if ($project['image'])
        <figure class="shot">
            @if ($project['url'])
                <a href="{{ $project['url'] }}" target="_blank" rel="noopener" aria-label="Visit the live site">
            @endif
            <img src="{{ $project['image']['src'] }}" width="{{ $project['image']['width'] }}" height="{{ $project['image']['height'] }}" alt="Screenshot of the {{ Str::lcfirst($project['title']) }}">
            @if ($project['url'])
                </a>
            @endif
        </figure>
    @endif

    <div class="entry">
        <h2>What I worked on</h2>
        <ul class="work">
            @foreach ($project['work'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    <div class="entry">
        <h2>Built with</h2>
        <p>{{ implode(', ', $project['stack']) }}</p>
    </div>

    <a class="next" href="{{ route('project', $next['slug']) }}">
        <span class="muted">Next project</span>
        <strong>{{ $next['title'] }}</strong>
    </a>
</x-layout>
