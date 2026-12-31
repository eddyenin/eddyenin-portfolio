@props(['items'])
<ul {{ $attributes->class('stack') }} aria-label="Built with">
    @foreach ($items as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>
