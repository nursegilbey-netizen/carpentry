<?php

namespace Tests\Feature;

use App\Mail\NewLeadForOwner;
use App\Models\Lead;
use App\Models\PortfolioAsset;
use App\Models\PortfolioProject;
use App\Models\Service;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlannerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(ContentSeeder::class);
        Storage::fake('local');
        Mail::fake();
        RateLimiter::clear('inquiries');
    }

    private function payload(array $over = []): array
    {
        return array_merge([
            'service_id' => Service::where('slug', 'range-hood-surrounds')->value('id'),
            'zip' => '30253', 'description' => 'Tapered hood with a stained band over a 36 inch insert.',
            'name' => 'Pat', 'email' => 'pat'.uniqid().'@example.com', 'preferred_channel' => 'email', 'transactional_consent' => '1',
        ], $over);
    }

    public function test_planner_shows_picker_options_measuring_and_inspiration(): void
    {
        $html = $this->get('/start-project')->assertOk()->getContent();
        $this->assertStringContainsString('data-slug="range-hood-surrounds"', $html);
        $this->assertStringContainsString('name="answers[hood_shape]"', $html);
        $this->assertStringContainsString('data-measure-for="range-hood-surrounds"', $html);
        $this->assertStringContainsString('Countertop to ceiling', $html);
        $this->assertStringContainsString('Ceiling height', $html); // kitchen = room
        $this->assertStringContainsString('name="liked_asset_ids[]"', $html);
    }

    public function test_guided_answers_and_measurements_are_saved(): void
    {
        $this->post('/start-project', $this->payload([
            'answers' => ['hood_shape' => 'tapered', 'insert_width' => '36', 'finish' => 'mixed', 'door_style' => 'shaker'],
            'm' => ['range-hood-surrounds' => [[['width' => ['ft' => '6', 'in' => '2'], 'height' => ['ft' => '9']]]]],
        ]))->assertRedirect('/start-project/received');

        $lead = Lead::firstOrFail();
        $this->assertSame(['hood_shape' => 'tapered', 'insert_width' => '36', 'finish' => 'mixed'], $lead->answers, 'Answers for other services are dropped');
        $this->assertEquals(['items' => [['label' => 'Hood area', 'mode' => 'piece', 'width_in' => 74, 'height_in' => 108]]], $lead->measurements);
    }

    public function test_made_up_option_values_are_rejected(): void
    {
        $this->post('/start-project', $this->payload(['answers' => ['hood_shape' => 'spaceship']]))
            ->assertSessionHasErrors('answers.hood_shape');
        $this->assertSame(0, Lead::count());
    }

    public function test_not_sure_measurements(): void
    {
        $this->post('/start-project', $this->payload(['measure_unsure' => '1', 'm' => ['range-hood-surrounds' => [[['width' => ['ft' => '6']]]]]]));
        $this->assertSame(['unsure' => true], Lead::firstOrFail()->measurements);
    }

    public function test_liked_photos_must_be_public(): void
    {
        $public = PortfolioAsset::first();
        $hiddenProject = PortfolioProject::where('slug', 'reclaimed-wood-dresser')->first();
        $hiddenProject->update(['published' => false]);
        $hidden = $hiddenProject->assets()->first();

        $this->post('/start-project', $this->payload(['liked_asset_ids' => [$hidden->id]]))->assertSessionHasErrors('liked_asset_ids');
        $this->post('/start-project', $this->payload(['liked_asset_ids' => [999999]]))->assertSessionHasErrors('liked_asset_ids.0');
        $this->post('/start-project', $this->payload(['liked_asset_ids' => [$public->id, $public->id]]))->assertRedirect('/start-project/received');
        $this->assertSame([$public->id], Lead::firstOrFail()->liked_asset_ids);
    }

    public function test_photo_notes_and_markup_flags_follow_their_photos(): void
    {
        $this->post('/start-project', $this->payload([
            'photos' => [UploadedFile::fake()->image('a.jpg', 800, 600), UploadedFile::fake()->image('b.jpg', 800, 600)],
            'photo_notes' => ['', 'Hood goes here'],
            'photo_marked' => ['0', '1'],
        ]))->assertRedirect('/start-project/received');

        $atts = Lead::firstOrFail()->attachments()->orderBy('id')->get();
        $this->assertNull($atts[0]->note);
        $this->assertFalse($atts[0]->marked_up);
        $this->assertSame('Hood goes here', $atts[1]->note);
        $this->assertTrue($atts[1]->marked_up);
    }

    public function test_owner_email_lists_the_choices(): void
    {
        $this->post('/start-project', $this->payload([
            'answers' => ['hood_shape' => 'curved', 'insert_width' => '48'], 'm' => ['range-hood-surrounds' => [[['width' => ['ft' => '8']]]]],
        ]));
        $html = (new NewLeadForOwner(Lead::firstOrFail()))->render();
        $this->assertStringContainsString('Hood shape: Curved', $html);
        $this->assertStringContainsString('48″', $html);
        $this->assertStringContainsString('8′ wide', $html);
    }

    public function test_rooms_use_length_width_and_ceiling_height(): void
    {
        $this->post('/start-project', $this->payload([
            'service_id' => Service::where('slug', 'kitchen-transformations')->value('id'),
            'm' => ['kitchen-transformations' => [[['length' => ['ft' => '14'], 'width' => ['ft' => '12', 'in' => '6'], 'height' => ['ft' => '9']]]]],
        ]))->assertRedirect('/start-project/received');
        $this->assertSame('Kitchen: 14′ long × 12′ 6″ wide × 9′ ceiling', \App\Support\Planner::describeMeasurements(Lead::firstOrFail()->measurements));
    }

    public function test_builds_with_several_parts_keep_each_part(): void
    {
        $this->post('/start-project', $this->payload([
            'service_id' => Service::where('slug', 'fireplace-built-ins')->value('id'),
            'm' => [
                'fireplace-built-ins' => [
                    [['width' => ['ft' => '5'], 'height' => ['ft' => '4', 'in' => '6'], 'depth' => ['in' => '8']]],
                    [['width' => ['ft' => '4', 'in' => '6'], 'height' => ['ft' => '9']], ['width' => ['ft' => '4']]],
                ],
                'range-hood-surrounds' => [[['width' => ['ft' => '99']]]], // other services' fields are ignored
            ],
        ]))->assertRedirect('/start-project/received');
        $m = Lead::firstOrFail()->measurements;
        $this->assertSame(['Fireplace', 'Side 1', 'Side 2'], array_column($m['items'], 'label'));
        $this->assertSame('Fireplace: 5′ wide × 4′ 6″ high × 8″ deep; Side 1: 4′ 6″ wide × 9′ high; Side 2: 4′ wide', \App\Support\Planner::describeMeasurements($m));
    }

    public function test_built_ins_are_numbered_as_walls(): void
    {
        $this->post('/start-project', $this->payload([
            'service_id' => Service::where('slug', 'built-ins')->value('id'),
            'm' => ['built-ins' => [[['width' => ['ft' => '10']], ['width' => ['ft' => '6']]]]],
        ]))->assertRedirect('/start-project/received');
        $this->assertSame(['Wall 1', 'Wall 2'], array_column(Lead::firstOrFail()->measurements['items'], 'label'));
    }

    public function test_kitchen_counts_and_countertops(): void
    {
        $this->post('/start-project', $this->payload([
            'service_id' => Service::where('slug', 'kitchen-transformations')->value('id'),
            'answers' => ['counts' => ['cabinets' => '18', 'doors' => '24', 'drawers' => '']],
            'm' => ['kitchen-transformations' => [[], [['width' => ['ft' => '9'], 'depth' => ['ft' => '2', 'in' => '1']], ['width' => ['ft' => '4']]]]],
        ]))->assertRedirect('/start-project/received');
        $lead = Lead::firstOrFail();
        $this->assertSame(['cabinets' => 18, 'doors' => 24], $lead->answers['counts']);
        $this->assertSame('Countertop section 1: 9′ long × 2′ 1″ deep; Countertop section 2: 4′ long', \App\Support\Planner::describeMeasurements($lead->measurements));
        $html = (new NewLeadForOwner($lead))->render();
        $this->assertStringContainsString('Cabinets: 18, Doors: 24', $html);
    }

    public function test_bad_counts_are_rejected(): void
    {
        $this->post('/start-project', $this->payload([
            'service_id' => Service::where('slug', 'kitchen-transformations')->value('id'),
            'answers' => ['counts' => ['cabinets' => '-3']],
        ]))->assertSessionHasErrors('answers.counts');
        $this->assertSame(0, Lead::count());
    }

    public function test_old_cabinet_page_redirects_to_kitchen(): void
    {
        $this->get('/services/cabinet-transformations')->assertRedirect('/services/kitchen-transformations')->assertStatus(301);
        $this->get('/services/kitchen-transformations')->assertOk()->assertSee('Kitchen Transformations');
    }

    public function test_bad_measurements_are_rejected(): void
    {
        $this->post('/start-project', $this->payload(['m' => ['range-hood-surrounds' => [[['width' => ['ft' => '6', 'in' => '14']]]]]]))
            ->assertSessionHasErrors('m.range-hood-surrounds.0.0.width.in');
    }

    public function test_owner_picked_sample_photos_replace_the_automatic_set(): void
    {
        $auto = $this->get('/start-project')->getContent();
        $picked = PortfolioAsset::where('base_path', 'images/portfolio/hood-detail')->first();
        $picked->update(['show_in_planner' => true]);

        $html = $this->get('/start-project')->getContent();
        $this->assertSame(1, substr_count($html, 'name="liked_asset_ids[]"'));
        $this->assertStringContainsString('value="'.$picked->id.'"', $html);
        $this->assertGreaterThan(1, substr_count($auto, 'name="liked_asset_ids[]"'));
    }
}
