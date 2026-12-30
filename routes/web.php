<?php

use App\Http\Controllers\PageController;
use App\Support\Journal;
use App\Support\Portfolio;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/index.json', 'home');

    foreach (['projects', 'experience', 'skills', 'achievements', 'journal', 'resume', 'contact'] as $page) {
        Route::get("/{$page}", $page)->name($page);
        Route::get("/{$page}.json", $page);
    }

    Route::get('/projects/{slug}.json', 'project');
    Route::get('/projects/{slug}', 'project')->name('project');
    Route::get('/journal/{slug}.json', 'post');
    Route::get('/journal/{slug}', 'post')->name('post');
});

Route::get('/sitemap.xml', function (Portfolio $portfolio, Journal $journal) {
    $urls = collect([route('home')])
        ->merge(collect($portfolio->navigation())->map(fn ($page) => route($page)))
        ->merge($portfolio->projects()->map(fn ($project) => route('project', $project['slug'])))
        ->merge($journal->posts()->map(fn ($post) => route('post', $post['slug'])));

    return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
});
