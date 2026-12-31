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
        return [['/'], ['/projects'], ['/contact']];
    }

    #[DataProvider('pages')]
    public function test_page_and_its_json_twin_load(string $path): void
    {
        $this->get($path)->assertOk()->assertHeaderMissing('Set-Cookie');
        $this->get(($path === '/' ? '/index' : $path).'.json')->assertOk()->assertJsonStructure(['data']);
    }

    public function test_home_shows_the_name_and_the_brand(): void
    {
        $this->get('/')->assertSee('<span>Edidiong</span>', false)->assertSee('<span>Daniel</span>', false)->assertSee('>Eddyenin</a>', false);
    }

    public function test_every_project_has_a_page(): void
    {
        foreach (config('portfolio.projects') as $project) {
            $this->get("/projects/{$project['slug']}")->assertOk()->assertSee($project['title']);
            $this->get("/projects/{$project['slug']}.json")->assertOk()->assertJsonPath('data.project.slug', $project['slug']);
        }
    }

    public function test_picture_and_live_link_show_only_when_a_project_has_them(): void
    {
        config(['portfolio.projects.0.slug' => 'relationship-platform', 'portfolio.projects.0.url' => 'https://example.com/live', 'portfolio.projects.1.url' => null]);
        $this->get('/projects/relationship-platform')->assertSee('Visit live site')->assertSee('https://example.com/live')->assertSee('/images/projects/relationship-platform.webp');

        config(['portfolio.projects.1.slug' => 'no-picture']);
        $this->get('/projects/no-picture')->assertOk()->assertDontSee('Visit live site')->assertDontSee('<img', false);
    }

    public function test_skills_are_hidden_while_empty(): void
    {
        $this->get('/skills')->assertNotFound();
        $this->get('/')->assertDontSee('Tools I reach for')->assertDontSee('href="/skills"', false);
    }

    public function test_only_projects_with_an_address_link_to_a_live_site(): void
    {
        foreach (config('portfolio.projects') as $project) {
            $page = $this->get('/projects/'.$project['slug'])->assertOk();
            $project['url'] ? $page->assertSee('Visit live site') : $page->assertDontSee('Visit live site');
            foreach ($project['stack'] as $tool) {
                $page->assertSee("<li>{$tool}</li>", false);
            }
        }
    }

    public function test_unknown_addresses_return_404(): void
    {
        $this->get('/projects/nope')->assertNotFound()->assertSee('Page not found');
        $this->get('/projects/nope.json')->assertNotFound()->assertHeader('Content-Type', 'application/json');
    }

    public function test_empty_sections_are_hidden(): void
    {
        config(['portfolio.achievements' => [], 'portfolio.experience' => []]);
        $this->get('/achievements')->assertNotFound();
        $this->get('/experience')->assertNotFound();
        $this->get('/')->assertDontSee('>Achievements<', false);
    }

    public function test_filled_sections_appear(): void
    {
        config(['portfolio.achievements' => [['title' => 'A certificate', 'issuer' => 'An issuer', 'year' => '2026']]]);
        config(['portfolio.experience' => [['company' => 'A company', 'role' => 'Developer', 'start' => '2024', 'end' => null, 'summary' => 'Work.']]]);
        $this->get('/achievements')->assertOk()->assertSee('A certificate');
        $this->get('/experience')->assertOk()->assertSee('A company');
        $this->get('/')->assertSee('>Achievements<', false);
    }

    public function test_resume_button_appears_once_the_pdf_is_added(): void
    {
        config(['portfolio.resume' => 'not-there.pdf']);
        $this->get('/resume')->assertNotFound();
        $this->get('/')->assertDontSee('View résumé');

        config(['portfolio.resume' => 'robots.txt']); // Any file that exists will do.
        $this->get('/resume')->assertRedirect('/robots.txt');
        $this->get('/')->assertSee('View résumé')->assertDontSee('>Résumé<', false);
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
