@props(['projects'])
<ul class="projects">
    @foreach ($projects as $project)
        <li>
            <a href="{{ route('project', $project['slug']) }}">
                <h3>{{ $project['title'] }}</h3>
                <p class="sector">{{ $project['client'] ?? $project['sector'] }}</p>
                <p class="summary">{{ $project['summary'] }}</p>
            </a>
        </li>
    @endforeach
</ul>
