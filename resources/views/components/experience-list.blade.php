@props(['experience', 'heading' => 'h3'])
@foreach ($experience as $job)
    <article class="job">
        <p class="dates">
            @if ($job['start'] ?? null)
                {{ $job['start'] }} to {{ $job['end'] ?? 'now' }}
            @endif
        </p>
        <div>
            <{{ $heading }}>{{ $job['role'] }}</{{ $heading }}>
            <p class="company">{{ $job['company'] }}</p>
            <p>{{ $job['summary'] }}</p>
        </div>
    </article>
@endforeach
