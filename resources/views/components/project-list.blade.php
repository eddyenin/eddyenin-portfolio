@props(['projects', 'heading' => 'h3'])
<ul class="cards">
    @foreach ($projects as $project)
        <li>
            <a href="{{ route('project', $project['slug']) }}">
                <span class="cover">
                    @if ($project['image'])
                        <img src="{{ $project['image']['src'] }}" width="{{ $project['image']['width'] }}" height="{{ $project['image']['height'] }}" alt="" loading="lazy">
                    @else
                        <x-icon :name="$project['icon'] ?? 'layers'" />
                    @endif
                </span>
                <div class="card-text">
                    <{{ $heading }}>{{ $project['title'] }}</{{ $heading }}>
                    <span class="summary">{{ $project['summary'] }}</span>
                    <x-stack :items="$project['stack']" />
                </div>
            </a>
        </li>
    @endforeach
</ul>
