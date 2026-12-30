<x-layout title="Journal" :$navigation :$jsonUrl>
    <h1 class="page-title">Journal</h1>
    <ul class="projects">
        @foreach ($posts as $post)
            <li>
                <a href="{{ route('post', $post['slug']) }}">
                    <h2>{{ $post['title'] }}</h2>
                    <p class="sector">{{ $post['draft'] ? 'Draft, only visible to you' : Carbon\Carbon::parse($post['date'])->format('j M Y') }}</p>
                    <p class="summary">{{ $post['summary'] }}</p>
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>
