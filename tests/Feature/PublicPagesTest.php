<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(ContentSeeder::class);
    }

    public static function routes(): array
    {
        return array_map(fn ($r) => [$r], ['/', '/services', '/services/range-hood-surrounds', '/portfolio', '/portfolio?category=Kitchens',
            '/portfolio/founder-kitchen-transformation', '/process', '/about', '/service-areas', '/faq', '/contact',
            '/start-project', '/privacy', '/terms', '/sitemap.xml']);
    }

    #[DataProvider('routes')]
    public function test_public_route_renders(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function test_unpublished_or_unconsented_projects_are_hidden(): void
    {
        PortfolioProject::where('slug', 'trestle-console-table')->update(['published' => false]);
        PortfolioProject::where('slug', 'reclaimed-wood-dresser')->update(['is_personal_project' => false, 'consent_on_file' => false]);

        $this->get('/portfolio/trestle-console-table')->assertNotFound();
        $this->get('/portfolio/reclaimed-wood-dresser')->assertNotFound();
        $this->get('/portfolio')->assertDontSee('Red Oak Trestle Console')->assertDontSee('Reclaimed-Wood Dresser');
        $this->get('/sitemap.xml')->assertDontSee('trestle-console-table');
    }

    public function test_prices_stay_hidden_until_owner_publishes_them(): void
    {
        $this->get('/services/range-hood-surrounds')->assertDontSee('$1,500');
    }

    public function test_no_street_address_or_unverified_claims_are_rendered(): void
    {
        foreach (['/', '/about', '/contact'] as $uri) {
            $this->get($uri)
                ->assertDontSee('Riverbend', false)
                ->assertDontSee('licensed and insured', false)
                ->assertDontSee('5-star', false);
        }
    }

    public function test_local_business_schema_uses_city_only(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('"addressLocality":"McDonough"', $html);
        $this->assertStringNotContainsString('streetAddress', $html);
    }

    public function test_non_production_pages_are_marked_noindex(): void
    {
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('noindex, nofollow', false);
    }

    public function test_every_internal_link_on_key_pages_resolves(): void
    {
        $seen = [];
        foreach (['/', '/portfolio', '/services', '/portfolio/founder-kitchen-transformation'] as $page) {
            $base = rtrim(url('/'), '/');
            preg_match_all('/href="('.preg_quote($base, '/').'[^"#]*)"/', $this->get($page)->getContent(), $m);
            foreach (array_unique($m[1]) as $url) {
                $path = substr($url, strlen($base)) ?: '/';
                if (isset($seen[$path]) || str_starts_with($path, '/favicon') || str_starts_with($path, '/build') || preg_match('/\.(png|svg|ico|webmanifest)$/', $path)) {
                    continue;
                }
                $seen[$path] = true;
                $this->get($path)->assertOk();
            }
        }
        $this->assertArrayHasKey('/portfolio/founder-kitchen-transformation', $seen, 'Portfolio cards must link by slug');
    }

    public function test_reseeding_never_overwrites_owner_edits(): void
    {
        PortfolioProject::where('slug', 'founder-kitchen-transformation')->update(['title' => 'Kitchen Transformation']);
        \App\Models\Service::where('slug', 'built-ins')->update(['summary' => 'Owner wording']);

        $kitchenPhotos = PortfolioProject::where('slug', 'founder-kitchen-transformation')->first()->assets()->count();
        $this->seed(ContentSeeder::class);

        $this->assertSame('Kitchen Transformation', PortfolioProject::where('slug', 'founder-kitchen-transformation')->value('title'));
        $this->assertSame('Owner wording', \App\Models\Service::where('slug', 'built-ins')->value('summary'));
        $this->assertSame($kitchenPhotos, PortfolioProject::where('slug', 'founder-kitchen-transformation')->first()->assets()->count());
    }

    public function test_craftsman_projects_are_in_the_portfolio_and_can_be_added_later(): void
    {
        $this->get('/portfolio')->assertOk()->assertSee('Commercial Millwork')->assertSee('Deck &amp; Stairs', false)->assertSee('Front Entry Door Replacement');
        $this->get('/portfolio/commercial-millwork')->assertOk()->assertSee('mosaic-desk-960.webp');
        $count = \App\Models\PortfolioProject::count();
        $this->seed(\Database\Seeders\MorePortfolioSeeder::class); // re-running adds nothing
        $this->assertSame($count, \App\Models\PortfolioProject::count());
        foreach (\Database\Seeders\ContentSeeder::moreProjects() as $p) {
            foreach ($p['assets'] as [$file]) {
                $this->assertFileExists(public_path("images/portfolio/{$file}-960.webp"));
            }
        }
    }

    public function test_service_areas_are_one_list(): void
    {
        foreach (['/service-areas', '/'] as $url) {
            $this->get($url)->assertOk()->assertSee('Peachtree City')->assertSee('Buckhead')->assertSee('McDonough')
                ->assertDontSee('Selectively')->assertDontSee('First priority');
        }
    }

    public function test_logo_icons_and_share_image_are_wired_up(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        foreach (['images/brand/gilbey-logo-wordmark.svg', 'images/brand/gilbey-logo-wordmark-reversed.svg', 'favicon.ico', 'apple-touch-icon.png', 'site.webmanifest', 'images/brand/og-default.png', 'images/brand/gilbey-mark.png'] as $file) {
            $this->assertStringContainsString($file, $html);
            $this->assertFileExists(public_path($file));
        }
        foreach (['gilbey-logo.svg', 'gilbey-logo-black.svg', 'gilbey-logo-white.svg', 'gilbey-mark-simple.svg', 'email-logo.png'] as $file) {
            $this->assertFileExists(public_path("images/brand/{$file}"));
        }
    }

    public function test_gallery_photos_are_all_in_and_reseeding_is_safe(): void
    {
        foreach (\Database\Seeders\GalleryPhotosSeeder::PHOTOS as $slug => $photos) {
            foreach ($photos as [$file]) {
                $this->assertFileExists(public_path("images/portfolio/{$file}-960.webp"));
                $this->assertDatabaseHas('portfolio_assets', ['base_path' => "images/portfolio/{$file}"]);
            }
        }
        $stairs = PortfolioProject::where('slug', 'stair-rebuild-owners-home')->firstOrFail();
        $this->assertSame(['images/portfolio/stairs-original'], $stairs->assets()->where('role', 'before')->pluck('base_path')->all());
        $this->get('/portfolio/white-oak-floors')->assertOk()->assertSee('floors-before-living-960.webp');

        // Re-running adds nothing, and never brings back a project the owner deleted.
        PortfolioProject::where('slug', 'laundry-room')->first()->delete();
        $count = \App\Models\PortfolioAsset::count();
        $this->seed(\Database\Seeders\GalleryPhotosSeeder::class);
        $this->assertSame(0, PortfolioProject::where('slug', 'laundry-room')->count());
        $this->assertSame($count, \App\Models\PortfolioAsset::count());
    }
}
