@props(['contact'])
@if ($contact['email'])
    <p class="email"><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
@endif
@if ($contact['links'])
    <ul class="links">
        @foreach ($contact['links'] as $label => $url)
            <li><a href="{{ $url }}" rel="me noopener">{{ $label }}</a></li>
        @endforeach
    </ul>
@endif
@if (! $contact['email'] && ! $contact['links'])
    <p class="muted">Contact details will be here soon.</p>
@endif
