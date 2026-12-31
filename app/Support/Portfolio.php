<?php

namespace App\Support;

use Illuminate\Support\Collection;

class Portfolio
{
    /** @return array<string, mixed> */
    public function profile(): array
    {
        return [
            'name' => config('portfolio.name'),
            'role' => config('portfolio.role'),
            'tagline' => config('portfolio.tagline'),
            'intro' => config('portfolio.intro'),
            'location' => config('portfolio.location'),
            'availability' => config('portfolio.availability'),
        ];
    }

    /** @return array{email: ?string, links: array<string, string>} */
    public function contact(): array
    {
        return [
            'email' => config('portfolio.email'),
            'links' => array_filter(config('portfolio.links', [])),
        ];
    }

    /** @return Collection<int, array<string, mixed>> */
    public function projects(): Collection
    {
        return collect(config('portfolio.projects', []))
            ->map(fn (array $project) => $project + ['image' => $this->image($project['slug'])]);
    }

    /**
     * A project's picture is found by name: public/images/projects/{slug}.webp, .png or .jpg.
     *
     * @return array{src: string, width: int, height: int}|null
     */
    private function image(string $slug): ?array
    {
        foreach (['webp', 'png', 'jpg', 'jpeg'] as $extension) {
            $file = "images/projects/{$slug}.{$extension}";

            if (is_file(public_path($file)) && $size = getimagesize(public_path($file))) {
                return ['src' => "/{$file}", 'width' => $size[0], 'height' => $size[1]];
            }
        }

        return null;
    }

    /** @return array<string, mixed>|null */
    public function project(string $slug): ?array
    {
        return $this->projects()->firstWhere('slug', $slug);
    }

    /** @return array<int, array<string, mixed>> */
    public function experience(): array
    {
        return config('portfolio.experience', []);
    }

    /** @return array<int, array{name: string, icon: string, text: string}> */
    public function skills(): array
    {
        return config('portfolio.skills', []);
    }

    /** @return array<int, array<string, mixed>> */
    public function achievements(): array
    {
        return config('portfolio.achievements', []);
    }

    /** The address of the résumé PDF, once the file is in the public folder. */
    public function resume(): ?string
    {
        $file = config('portfolio.resume');

        return $file && is_file(public_path($file)) ? '/'.$file : null;
    }

    /**
     * Navigation links, without the sections that have nothing in them.
     *
     * @return array<int, string>
     */
    public function navigation(): array
    {
        return array_keys(array_filter([
            'projects' => $this->projects()->isNotEmpty(),
            'experience' => $this->experience() !== [],
            'skills' => $this->skills() !== [],
            'achievements' => $this->achievements() !== [],
            'contact' => true,
        ]));
    }

    /** @return array<int, string> */
    public function missing(): array
    {
        return array_keys(array_filter([
            'email' => blank(config('portfolio.email')),
            'links (GitHub, LinkedIn or X)' => $this->contact()['links'] === [],
            'location' => blank(config('portfolio.location')),
            'experience start dates' => collect($this->experience())->contains(fn ($job) => blank($job['start'] ?? null)),
            'achievements' => $this->achievements() === [],
            'résumé (save it as public/'.config('portfolio.resume').')' => $this->resume() === null,
        ]));
    }
}
