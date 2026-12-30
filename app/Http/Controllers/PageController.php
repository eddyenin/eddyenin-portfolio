<?php

namespace App\Http\Controllers;

use App\Support\Journal;
use App\Support\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Every page has a JSON twin at the same address plus ".json".
 */
class PageController extends Controller
{
    public function __construct(
        private readonly Request $request,
        private readonly Portfolio $portfolio,
        private readonly Journal $journal,
    ) {}

    public function home(): View|JsonResponse
    {
        return $this->respond('home', [
            'profile' => $this->portfolio->profile(),
            'projects' => $this->portfolio->projects(),
            'experience' => $this->portfolio->experience(),
            'skills' => $this->portfolio->skills(),
            'contact' => $this->portfolio->contact(),
        ]);
    }

    public function projects(): View|JsonResponse
    {
        return $this->respond('projects', ['projects' => $this->portfolio->projects()]);
    }

    public function project(string $slug): View|JsonResponse
    {
        $projects = $this->portfolio->projects();
        $project = $this->portfolio->project($slug) ?? abort(404);
        $position = $projects->search(fn ($item) => $item['slug'] === $slug);

        return $this->respond('project', ['project' => $project], [
            'next' => $projects->get($position + 1) ?? $projects->first(),
        ]);
    }

    public function experience(): View|JsonResponse
    {
        return $this->respond('experience', ['experience' => $this->portfolio->experience()]);
    }

    public function skills(): View|JsonResponse
    {
        return $this->respond('skills', ['skills' => $this->portfolio->skills()]);
    }

    public function achievements(): View|JsonResponse
    {
        $achievements = $this->portfolio->achievements();
        abort_if($achievements === [], 404);

        return $this->respond('achievements', ['achievements' => $achievements]);
    }

    public function journal(): View|JsonResponse
    {
        $posts = $this->journal->posts();
        abort_if($posts->isEmpty(), 404);

        return $this->respond('journal', [
            'posts' => $posts->map(fn ($post) => collect($post)->except('html')->all()),
        ]);
    }

    public function post(string $slug): View|JsonResponse
    {
        return $this->respond('post', ['post' => $this->journal->find($slug) ?? abort(404)]);
    }

    public function resume(): View|JsonResponse
    {
        return $this->respond('resume', [
            'profile' => $this->portfolio->profile(),
            'contact' => $this->portfolio->contact(),
            'experience' => $this->portfolio->experience(),
            'projects' => $this->portfolio->projects(),
            'skills' => $this->portfolio->skills(),
            'achievements' => $this->portfolio->achievements(),
        ]);
    }

    public function contact(): View|JsonResponse
    {
        return $this->respond('contact', ['contact' => $this->portfolio->contact()]);
    }

    /**
     * @param  array<string, mixed>  $data  Sent to both the page and its JSON twin.
     * @param  array<string, mixed>  $extra  Sent to the page only.
     */
    private function respond(string $page, array $data, array $extra = []): View|JsonResponse
    {
        if ($this->request->is('*.json')) {
            return response()->json(
                ['data' => $data],
                options: JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
            );
        }

        return view("pages.{$page}", $data + $extra + [
            'navigation' => $this->portfolio->navigation(),
            'jsonUrl' => $page === 'home' ? '/index.json' : '/'.$this->request->path().'.json',
        ]);
    }
}
