<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use League\CommonMark\Extension\FrontMatter\FrontMatterExtension;
use League\CommonMark\Extension\FrontMatter\Output\RenderedContentWithFrontMatter;
use League\CommonMark\GithubFlavoredMarkdownConverter;

/**
 * Reads Markdown posts from content/journal. The file name is the URL.
 */
class Journal
{
    /** @var Collection<int, array<string, mixed>>|null */
    private ?Collection $posts = null;

    /** @return Collection<int, array<string, mixed>> */
    public function posts(): Collection
    {
        return $this->posts ??= collect(File::glob(base_path('content/journal/*.md')))
            ->map(fn (string $path) => $this->parse($path))
            ->reject(fn (array $post) => $post['draft'] && ! app()->isLocal())
            ->sortByDesc('date')
            ->values();
    }

    /** @return array<string, mixed>|null */
    public function find(string $slug): ?array
    {
        return $this->posts()->firstWhere('slug', $slug);
    }

    /** @return array<string, mixed> */
    private function parse(string $path): array
    {
        $converter = new GithubFlavoredMarkdownConverter;
        $converter->getEnvironment()->addExtension(new FrontMatterExtension);
        $result = $converter->convert(File::get($path));
        $meta = $result instanceof RenderedContentWithFrontMatter ? (array) $result->getFrontMatter() : [];
        $slug = pathinfo($path, PATHINFO_FILENAME);

        return [
            'slug' => $slug,
            'title' => $meta['title'] ?? Str::headline($slug),
            'summary' => $meta['summary'] ?? null,
            'date' => Carbon::parse($meta['date'] ?? File::lastModified($path))->toDateString(),
            'draft' => (bool) ($meta['draft'] ?? false),
            'html' => $result->getContent(),
        ];
    }
}
