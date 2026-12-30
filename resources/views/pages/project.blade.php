<x-layout :title="$project['title']" :description="$project['summary']" :$navigation :$jsonUrl>
    <h1 class="page-title">{{ $project['title'] }}</h1>
    <p class="lead">{{ $project['summary'] }}</p>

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

    @if ($project['url'])
        <div class="entry">
            <h2>Live site</h2>
            <p><a href="{{ $project['url'] }}" rel="noopener">{{ $project['url'] }}</a></p>
        </div>
    @endif

    <a class="next" href="{{ route('project', $next['slug']) }}">
        <span class="muted">Next project</span>
        <strong>{{ $next['title'] }}</strong>
    </a>
</x-layout>
