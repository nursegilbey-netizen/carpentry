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
        $this->assertStringContainsString('data-measure="hood"', $html);
        $this->assertStringContainsString('name="liked_asset_ids[]"', $html);
    }

    public function test_guided_answers_and_measurements_are_saved(): void
    {
        $this->post('/start-project', $this->payload([
            'answers' => ['hood_shape' => 'tapered', 'insert_width' => '36', 'finish' => 'mixed', 'door_style' => 'shaker'],
            'width_ft' => '6', 'width_in' => '2', 'height_ft' => '9',
        ]))->assertRedirect('/start-project/received');

        $lead = Lead::firstOrFail();
        $this->assertSame(['hood_shape' => 'tapered', 'insert_width' => '36', 'finish' => 'mixed'], $lead->answers, 'Answers for other services are dropped');
        $this->assertEquals(['width_in' => 74, 'height_in' => 108], $lead->measurements);
    }

    public function test_made_up_option_values_are_rejected(): void
    {
        $this->post('/start-project', $this->payload(['answers' => ['hood_shape' => 'spaceship']]))
            ->assertSessionHasErrors('answers.hood_shape');
        $this->assertSame(0, Lead::count());
    }

    public function test_not_sure_measurements(): void
    {
        $this->post('/start-project', $this->payload(['measure_unsure' => '1', 'width_ft' => '6']));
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
            'answers' => ['hood_shape' => 'curved', 'insert_width' => '48'], 'width_ft' => '8',
        ]));
        $html = (new NewLeadForOwner(Lead::firstOrFail()))->render();
        $this->assertStringContainsString('Hood shape: Curved', $html);
        $this->assertStringContainsString('48″', $html);
        $this->assertStringContainsString('8′ wide', $html);
    }
}
