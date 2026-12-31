@props(['contact'])
<ul class="contact">
    @if ($contact['email'])
        <li class="contact-email">
            <a href="mailto:{{ $contact['email'] }}">
                <span class="label">Email</span>
                <span class="value">{{ $contact['email'] }}</span>
            </a>
            <button class="copy" type="button" data-copy="{{ $contact['email'] }}" hidden>Copy</button>
        </li>
    @endif
    @foreach ($contact['links'] as $label => $url)
        <li>
            <a href="{{ $url }}" target="_blank" rel="me noopener">
                <span class="label">{{ $label }}</span>
                <span class="value">{{ Str::of($url)->trim('/')->afterLast('/')->ltrim('@') }}</span>
            </a>
        </li>
    @endforeach
</ul>
@if (! $contact['email'] && ! $contact['links'])
    <p class="muted">Contact details will be here soon.</p>
@endif
