@props(['projects', 'heading' => 'h3'])
<ul class="cards">
    @foreach ($projects as $project)
        <li>
            <a href="{{ route('project', $project['slug']) }}">
                <p class="sector">{{ $project['client'] ?? $project['sector'] }}</p>
                <{{ $heading }}>{{ $project['title'] }}</{{ $heading }}>
                <p class="summary">{{ $project['summary'] }}</p>
                <p class="stack">{{ implode(', ', array_slice($project['stack'], 0, 4)) }}</p>
            </a>
        </li>
    @endforeach
</ul>
