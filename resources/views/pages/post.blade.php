<x-layout :title="$post['title']" :description="$post['summary']" :$navigation :$jsonUrl>
    <article>
        <h1 class="page-title">{{ $post['title'] }}</h1>
        <p class="muted"><time datetime="{{ $post['date'] }}">{{ Carbon\Carbon::parse($post['date'])->format('j F Y') }}</time></p>
        <div class="prose post">{!! $post['html'] !!}</div>
    </article>
</x-layout>
