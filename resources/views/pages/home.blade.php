<x-layout :$navigation :$jsonUrl>
    <section class="hero">
        @if ($profile['availability'] || $profile['location'])
            <p class="availability">{{ implode(', based in ', array_filter([$profile['availability'], $profile['location']])) }}</p>
        @endif
        <div class="hero-top">
            <h1>
                @foreach (config('portfolio.headline') as $line)
                    <span class="line">{{ $line }}</span>
                @endforeach
            </h1>
            @if (config('portfolio.photo'))
                <img class="portrait" src="/{{ config('portfolio.photo') }}" width="960" height="1200" alt="{{ $profile['name'] }}, smiling, in a dark hoodie and glasses">
            @endif
        </div>
        <div class="hero-text">
            <div>
                <p class="tagline">{{ $profile['tagline'] }}</p>
                <p class="intro">{{ $profile['intro'] }}</p>
                <p class="actions">
                    <a class="button" href="{{ route('contact') }}">Contact me</a>
                    @if ($resume)
                        <a class="button button-plain" href="{{ $resume }}" target="_blank" rel="noopener">View résumé</a>
                    @else
                        <a class="button button-plain" href="{{ route('projects') }}">View projects</a>
                    @endif
                </p>
            </div>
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
    </section>

    <x-section title="Projects">
        <x-slot:aside>
            <x-server-art />
        </x-slot:aside>
        <x-project-list :$projects />
    </x-section>

    @if ($experience)
        <x-section title="Experience">
            <x-experience-list :$experience />
        </x-section>
    @endif

    <x-section title="Skills">
        <x-slot:aside>
            <x-code-window />
        </x-slot:aside>
        <x-skill-list :$skills />
    </x-section>

    <x-section title="Get in touch">
        <p class="lead">Hiring, or have something to build? Email is the quickest way to reach me.</p>
        <x-contact-links :$contact />
    </x-section>
</x-layout>
