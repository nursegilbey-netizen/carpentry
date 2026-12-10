<?php

namespace Tests\Feature;

use App\Filament\Pages\BusinessSettings;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\Leads\Pages\ViewLead;
use App\Filament\Resources\PortfolioProjects\Pages\EditPortfolioProject;
use App\Filament\Resources\PortfolioProjects\RelationManagers\AssetsRelationManager;
use App\Models\Attachment;
use App\Models\Lead;
use App\Models\PortfolioProject;
use App\Models\User;
use App\Services\LeadIntake;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(ContentSeeder::class);
        Mail::fake();
        Storage::fake('local');
    }

    private function owner(): User
    {
        $u = User::factory()->create();
        $u->forceFill(['role' => User::ROLE_OWNER])->save();
        $u->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $u->save();

        return $u;
    }

    private function lead(array $over = [], array $photos = []): Lead
    {
        return app(LeadIntake::class)->handle(array_merge([
            'name' => 'Dana', 'email' => 'dana@example.com', 'zip' => '30253', 'description' => 'Painted range hood surround over a 36 inch insert.',
            'preferred_channel' => 'email', 'transactional_consent' => '1', 'budget_band' => '7k_15k', 'timing' => '1_3_months',
        ], $over), $photos, '127.0.0.1')['lead'];
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/leads')->assertRedirect('/admin/login');
    }

    public function test_non_owner_accounts_are_denied(): void
    {
        $staff = User::factory()->create(); // default role: staff
        $this->actingAs($staff)->get('/admin')->assertForbidden();
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $u = User::create(['name' => 'X', 'email' => 'x@example.com', 'password' => 'secret-password', 'role' => 'owner']);
        $this->assertNotSame('owner', $u->fresh()->role);
    }

    public function test_owner_without_2fa_must_set_it_up_first(): void
    {
        $u = User::factory()->create();
        $u->forceFill(['role' => User::ROLE_OWNER])->save();
        $this->actingAs($u)->get('/admin/leads')->assertRedirect();
    }

    public function test_owner_with_2fa_can_open_every_screen(): void
    {
        $lead = $this->lead();
        $this->actingAs($this->owner());
        foreach (['/admin', '/admin/leads', "/admin/leads/{$lead->id}", '/admin/portfolio-projects', '/admin/portfolio-projects/founder-kitchen-transformation/edit',
            '/admin/services', '/admin/services/1/edit', '/admin/planner-samples', '/admin/faqs', '/admin/service-areas', '/admin/business-settings'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_lead_photos_are_owner_only(): void
    {
        $lead = $this->lead([], [UploadedFile::fake()->image('room.jpg', 800, 600)]);
        $att = Attachment::firstOrFail();

        $this->get(route('admin.attachments.show', $att))->assertRedirect();
        $this->actingAs(User::factory()->create())->get(route('admin.attachments.show', $att))->assertForbidden();
        $this->actingAs($this->owner())->get(route('admin.attachments.show', $att))->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_status_change_requires_reason_for_decline_and_is_recorded(): void
    {
        $lead = $this->lead();
        $this->actingAs($this->owner());

        Livewire::test(ViewLead::class, ['record' => $lead->getRouteKey()])
            ->callAction('changeStatus', ['to' => 'declined', 'reason' => ''])
            ->assertHasFormErrors(['reason' => 'required']);

        Livewire::test(ViewLead::class, ['record' => $lead->getRouteKey()])
            ->callAction('changeStatus', ['to' => 'declined', 'reason' => 'Outside scope: plumbing'])
            ->assertHasNoFormErrors();

        $this->assertSame('declined', $lead->fresh()->status);
        $this->assertDatabaseHas('audit_events', ['action' => 'lead.status_changed', 'entity_id' => $lead->id]);
    }

    public function test_list_tabs_and_outside_area_flag(): void
    {
        $inside = $this->lead();
        $outside = $this->lead(['email' => 'far@example.com', 'zip' => '30080', 'description' => 'Smyrna cabinet extension project please.']);
        $this->assertFalse($inside->outside_service_area);
        $this->assertTrue($outside->outside_service_area);
        $this->assertGreaterThan($outside->score, $inside->score);

        $this->actingAs($this->owner());
        Livewire::test(ListLeads::class)->assertCanSeeTableRecords([$inside, $outside]);
    }

    public function test_photo_upload_is_resized_stripped_and_original_removed(): void
    {
        $this->actingAs($this->owner());
        $project = PortfolioProject::firstOrFail();
        $before = $project->assets()->count();

        Livewire::test(AssetsRelationManager::class, ['ownerRecord' => $project, 'pageClass' => EditPortfolioProject::class])
            ->callTableAction('create', data: [
                'upload' => UploadedFile::fake()->image('new-hood.jpg', 2400, 1800),
                'alt_text' => 'New hood photo',
                'role' => 'detail',
            ])
            ->assertHasNoTableActionErrors();

        $asset = $project->assets()->reorder()->latest('id')->first();
        $this->assertSame($before + 1, $project->assets()->count());
        $this->assertStringStartsWith('images/portfolio/uploads/', $asset->base_path);
        foreach ([480, 960, 1600] as $s) {
            $this->assertFileExists(public_path("{$asset->base_path}-{$s}.webp"));
        }
        $this->assertSame(960, $asset->width);
        $this->assertSame([], Storage::disk('local')->allFiles('portfolio-incoming'), 'Original upload should be deleted');

        $asset->delete();
        $this->assertFileDoesNotExist(public_path("{$asset->base_path}-960.webp"));
    }

    public function test_photos_can_be_moved_to_another_project(): void
    {
        $this->actingAs($this->owner());
        $from = PortfolioProject::where('slug', 'commercial-millwork')->firstOrFail();
        $to = PortfolioProject::where('slug', 'deck-and-stairs')->firstOrFail();
        $toBefore = $to->assets()->count();
        $cover = $from->assets()->where('role', 'cover')->firstOrFail();
        $detail = $from->assets()->where('role', 'detail')->firstOrFail();

        $rm = fn () => Livewire::test(AssetsRelationManager::class, ['ownerRecord' => $from, 'pageClass' => EditPortfolioProject::class]);
        $rm()->callTableAction('move', $detail, data: ['target' => $to->id])->assertHasNoTableActionErrors();
        $rm()->callTableBulkAction('move', [$cover], data: ['target' => $to->id])->assertHasNoTableActionErrors();

        $this->assertSame($toBefore + 2, $to->assets()->count());
        $this->assertSame('detail', $cover->fresh()->role, 'the target keeps its own cover');
        $this->assertSame(1, $to->assets()->where('role', 'cover')->count());
        $this->assertFileExists(public_path($detail->fresh()->base_path.'-960.webp'), 'files are kept');
        $this->assertGreaterThan($to->assets()->where('id', '!=', $detail->id)->where('id', '!=', $cover->id)->max('sort'), $detail->fresh()->sort);
    }

    public function test_customer_project_cannot_be_published_without_consent(): void
    {
        $this->expectException(ValidationException::class);
        PortfolioProject::firstOrFail()->update(['is_personal_project' => false, 'consent_on_file' => false, 'published' => true]);
    }

    public function test_business_settings_override_public_site(): void
    {
        $this->actingAs($this->owner());
        Livewire::test(BusinessSettings::class)
            ->fillForm(['phone' => '(678) 555-0199', 'email' => 'hello@gilbeycarpentry.com'])
            ->call('save')
            ->assertHasNoFormErrors();

        // Simulate the next request booting with the saved overrides.
        $this->refreshApplication();
        $this->withoutVite();
        $this->get('/contact')->assertSee('(678) 555-0199')->assertSee('hello@gilbeycarpentry.com');
    }

    public function test_logo_options_change_the_header_and_footer(): void
    {
        $this->withoutVite();
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('gilbey-logo-wordmark.svg', $home);
        $this->assertStringContainsString('sm:h-40', $home); // 2× large by default
        $this->assertStringContainsString('Custom Cabinetry &amp; Architectural Woodwork</span>', $home);

        $this->actingAs($this->owner());
        Livewire::test(BusinessSettings::class)
            ->fillForm(['header_logo' => 'full', 'header_logo_size' => '3xl', 'header_subtext' => 'tagline', 'tagline' => 'Built with precision and integrity', 'footer_logo' => 'full'])
            ->call('save')->assertHasNoFormErrors();
        $this->applySavedSettings();
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('images/brand/gilbey-logo.svg', $html);
        $this->assertStringContainsString('gilbey-logo-reversed.svg', $html);
        $this->assertStringContainsString('sm:h-48', $html);
        $this->assertStringContainsString('Built with precision and integrity</span>', $html);

        Livewire::test(BusinessSettings::class)->fillForm(['header_subtext' => 'none'])->call('save')->assertHasNoFormErrors();
        $this->applySavedSettings();
        $this->assertStringNotContainsString('integrity</span>', $this->get('/')->getContent());
    }

    public function test_owner_can_pick_the_home_banner_photo_and_it_survives_saving_settings(): void
    {
        $this->withoutVite();
        $this->assertStringContainsString('kitchen-hero-1600.webp', $this->get('/')->getContent());

        $this->actingAs($this->owner());
        $project = PortfolioProject::where('slug', 'founder-kitchen-transformation')->firstOrFail();
        $photo = $project->assets()->where('base_path', 'images/portfolio/sink-wall-finished')->firstOrFail();
        Livewire::test(AssetsRelationManager::class, ['ownerRecord' => $project, 'pageClass' => EditPortfolioProject::class])
            ->callTableAction('homeBanner', $photo)->assertHasNoTableActionErrors();
        Livewire::test(BusinessSettings::class)->fillForm(['tagline' => 'Something else'])->call('save')->assertHasNoFormErrors();
        $this->applySavedSettings();

        $this->assertStringContainsString('sink-wall-finished-1600.webp', $this->get('/')->getContent());
        // A photo whose project is unpublished falls back to the original banner.
        $project->update(['published' => false]);
        $this->assertStringNotContainsString('sink-wall-finished-1600.webp', $this->get('/')->getContent());
    }

    /** What AppServiceProvider does on the next request. */
    private function applySavedSettings(): void
    {
        foreach (\App\Models\Setting::overrides() as $key => $value) {
            if ($value !== null && $value !== '') {
                config(["gilbey.{$key}" => $value]);
            }
        }
    }

    protected function tearDown(): void
    {
        File::cleanDirectory(public_path('images/portfolio/uploads'));
        File::put(public_path('images/portfolio/uploads/.gitkeep'), '');
        parent::tearDown();
    }
}
