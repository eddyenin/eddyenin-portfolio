@props(['experience'])
@foreach ($experience as $job)
    <article class="entry">
        <div>
            <h3>{{ $job['company'] }}</h3>
            @if ($job['start'] ?? null)
                <p class="muted">{{ $job['start'] }} to {{ $job['end'] ?? 'now' }}</p>
            @endif
        </div>
        <div class="prose">
            <p><strong>{{ $job['role'] }}</strong></p>
            <p>{{ $job['summary'] }}</p>
        </div>
    </article>
@endforeach
