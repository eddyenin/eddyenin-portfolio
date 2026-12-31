@props(['skills', 'heading' => 'h3'])
<ul class="tools">
    @foreach ($skills as $skill)
        <li>
            <span class="tool-icon"><x-icon :name="$skill['icon']" /></span>
            <{{ $heading }}>{{ $skill['name'] }}</{{ $heading }}>
            <p>{{ $skill['text'] }}</p>
        </li>
    @endforeach
</ul>
