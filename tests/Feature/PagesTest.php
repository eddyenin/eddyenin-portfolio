<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public static function pages(): array
    {
        return [['/'], ['/projects'], ['/experience'], ['/skills'], ['/resume'], ['/contact']];
    }

    #[DataProvider('pages')]
    public function test_page_and_its_json_twin_load(string $path): void
    {
        $this->get($path)->assertOk()->assertHeaderMissing('Set-Cookie');
        $this->get(($path === '/' ? '/index' : $path).'.json')->assertOk()->assertJsonStructure(['data']);
    }

    public function test_every_project_has_a_page(): void
    {
        foreach (config('portfolio.projects') as $project) {
            $this->get("/projects/{$project['slug']}")->assertOk()->assertSee($project['title']);
            $this->get("/projects/{$project['slug']}.json")->assertOk()->assertJsonPath('data.project.slug', $project['slug']);
        }
    }

    public function test_unknown_addresses_return_404(): void
    {
        $this->get('/projects/nope')->assertNotFound()->assertSee('Page not found');
        $this->get('/projects/nope.json')->assertNotFound()->assertHeader('Content-Type', 'application/json');
    }

    public function test_empty_sections_are_hidden(): void
    {
        config(['portfolio.achievements' => []]);
        $this->get('/achievements')->assertNotFound();
        $this->get('/')->assertDontSee('>Achievements<', false);
    }

    public function test_filled_sections_appear(): void
    {
        config(['portfolio.achievements' => [['title' => 'A certificate', 'issuer' => 'An issuer', 'year' => '2026']]]);
        $this->get('/achievements')->assertOk()->assertSee('A certificate');
        $this->get('/')->assertSee('>Achievements<', false);
    }

    public function test_drafts_stay_off_the_live_site(): void
    {
        $this->get('/journal/deploying-laravel-to-vercel')->assertNotFound();
    }

    public function test_production_pages_can_be_cached_by_the_cdn(): void
    {
        $this->app['env'] = 'production';
        $this->assertStringContainsString('s-maxage=86400', $this->get('/')->headers->get('Cache-Control'));
        $this->assertStringNotContainsString('s-maxage', $this->get('/missing')->headers->get('Cache-Control'));
    }

    public function test_sitemap_lists_projects(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('/projects/corporate-travel');
    }
}
