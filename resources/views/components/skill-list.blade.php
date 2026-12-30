@props(['skills'])
<dl class="skills">
    @foreach ($skills as $group => $items)
        <div>
            <dt>{{ $group }}</dt>
            <dd>{{ implode(', ', $items) }}</dd>
        </div>
    @endforeach
</dl>
