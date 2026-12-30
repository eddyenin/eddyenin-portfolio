<x-layout title="Résumé" :$navigation :$jsonUrl>
    <div class="resume">
        <div class="resume-head">
            <div>
                <h1 class="page-title">{{ $profile['name'] }}</h1>
                <p class="lead">{{ $profile['role'] }}</p>
            </div>
            <button class="button" type="button" data-print hidden>Print or save as PDF</button>
        </div>
        @if ($contact['email'] || $contact['links'])
            <p>{{ implode(', ', array_filter([$profile['location'], $contact['email'], ...array_values($contact['links'])])) }}</p>
        @endif
        <p class="prose">{{ $profile['intro'] }}</p>

        <h2>Experience</h2>
        <x-experience-list :$experience />

        <h2>Selected projects</h2>
        @foreach ($projects->take(4) as $project)
            <article class="entry">
                <h3>{{ $project['title'] }}</h3>
                <ul class="work">
                    @foreach (array_slice($project['work'], 0, 3) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </article>
        @endforeach

        <h2>Skills</h2>
        <x-skill-list :$skills />

        @if ($achievements)
            <h2>Achievements</h2>
            <ul class="work">
                @foreach ($achievements as $item)
                    <li>{{ $item['title'] }}, {{ $item['issuer'] }}, {{ $item['year'] }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layout>
