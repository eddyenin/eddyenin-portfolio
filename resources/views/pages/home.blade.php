<x-layout :$navigation :$jsonUrl>
    <x-panel class="hero invert">
        <div class="hero-text">
            @if ($profile['availability'] || $profile['location'])
                <p class="availability">{{ implode(', based in ', array_filter([$profile['availability'], $profile['location']])) }}</p>
            @endif
            <h1 class="signature">
                @foreach (explode(' ', $profile['name'], 2) as $part)
                    <span>{{ $part }}</span>
                @endforeach
            </h1>
            <p class="statement">{{ config('portfolio.statement') }}</p>
            <p class="actions">
                <a class="button" href="{{ route('contact') }}">Contact me</a>
                @if ($resume)
                    <a class="button button-plain" href="{{ $resume }}" target="_blank" rel="noopener">View résumé</a>
                @else
                    <a class="button button-plain" href="{{ route('projects') }}">View projects</a>
                @endif
            </p>
        </div>
        <div>
            <x-xray />
            <p class="hint">Drag the line to see behind the screen</p>
        </div>
    </x-panel>

    <x-panel title="Projects">
        <x-project-list :$projects />
    </x-panel>

    <x-panel class="about">
        @if (config('portfolio.photo'))
            <img class="portrait" src="/{{ config('portfolio.photo') }}" width="960" height="1200" alt="{{ $profile['name'] }}, smiling, in a dark hoodie and glasses" loading="lazy">
        @endif
        <div class="about-text">
            <h2>{{ $profile['tagline'] }}</h2>
            <p class="about-lead">{{ $profile['intro'] }}</p>
        </div>
    </x-panel>

    @if ($skills)
        <x-panel title="Tools I reach for">
            <x-skill-list :$skills />
        </x-panel>
    @endif

    @if ($experience)
        <x-panel title="Experience">
            <x-experience-list :$experience />
        </x-panel>
    @endif

    <x-panel class="behind invert">
        <x-server-art />
        <div>
            <h2>See it answer</h2>
            <p class="intro">Send a real request to this site and watch the path it takes.</p>
            <div class="request" data-request="{{ $jsonUrl }}" hidden>
                <div class="request-head">
                    <span>GET {{ $jsonUrl }}</span>
                    <button type="button">Send request</button>
                </div>
                <div class="track">
                    <ol>
                        <li>Browser</li>
                        <li>Route</li>
                        <li>Controller</li>
                        <li>Data</li>
                    </ol>
                    <span class="packet" aria-hidden="true"></span>
                </div>
                <p class="request-status" role="status"></p>
            </div>
        </div>
    </x-panel>

    <x-panel class="closing">
        <div>
            <h2>Have something to build?</h2>
            <p class="intro">Email is the quickest way to reach me.</p>
            <x-contact-links :$contact />
        </div>
        @if (config('portfolio.desk_photo'))
            <img class="desk" src="/{{ config('portfolio.desk_photo') }}" width="960" height="1200" alt="" loading="lazy">
        @endif
    </x-panel>
</x-layout>
