<?php

namespace Tests\Feature;

use App\Mail\LeadAcknowledgement;
use App\Mail\NewLeadForOwner;
use App\Models\Attachment;
use App\Models\ContactConsent;
use App\Models\Lead;
use App\Models\Service;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LeadIntakeTest extends TestCase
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
        config(['gilbey.owner_notify_email' => 'owner@example.test']);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'service_id' => Service::where('slug', 'range-hood-surrounds')->value('id'),
            'zip' => '30253',
            'city' => 'McDonough',
            'description' => 'Looking for a painted range hood surround over a 36 inch insert.',
            'budget_band' => '3k_7k',
            'timing' => '1_3_months',
            'name' => 'Test Person',
            'email' => 'Test.Person@Example.com',
            'phone' => '(404) 555-0100',
            'preferred_channel' => 'text',
            'transactional_consent' => '1',
        ], $overrides);
    }

    public function test_valid_inquiry_creates_lead_contact_consents_and_queues_mail(): void
    {
        $res = $this->post('/start-project', $this->payload());

        $res->assertRedirect('/start-project/received');
        $lead = Lead::firstOrFail();
        $this->assertMatchesRegularExpression('/^GC-\d{4}-[A-Z2-9]{4}$/', $lead->reference_no);
        $this->assertSame('new', $lead->status);
        $this->assertSame('test.person@example.com', $lead->contact->email);
        $this->assertSame('+14045550100', $lead->contact->phone_e164);
        $this->assertCount(1, $lead->events);

        $this->assertTrue($lead->contact->hasConsent('email', 'transactional'));
        $this->assertTrue($lead->contact->hasConsent('sms', 'transactional'));
        $this->assertFalse($lead->contact->hasConsent('email', 'marketing'), 'Marketing consent must be opt-in');

        Mail::assertQueued(LeadAcknowledgement::class, fn ($m) => $m->hasTo('test.person@example.com'));
        Mail::assertQueued(NewLeadForOwner::class, fn ($m) => $m->hasTo('owner@example.test'));

        $this->followRedirects($res)->assertSee($lead->reference_no);
    }

    public function test_unknown_dimensions_and_budget_are_allowed(): void
    {
        $this->post('/start-project', $this->payload(['budget_band' => null, 'timing' => null, 'service_id' => null]))
            ->assertRedirect('/start-project/received');
        $this->assertSame(1, Lead::count());
    }

    public function test_transactional_consent_is_required_and_separate_from_marketing(): void
    {
        $this->post('/start-project', $this->payload(['transactional_consent' => null, 'marketing_consent' => '1']))
            ->assertSessionHasErrors('transactional_consent');
        $this->assertSame(0, Lead::count());
    }

    public function test_duplicate_submission_returns_existing_reference(): void
    {
        $this->post('/start-project', $this->payload());
        $res = $this->post('/start-project', $this->payload());

        $this->assertSame(1, Lead::count());
        $res->assertSessionHas('duplicate', true);
        $res->assertSessionHas('reference', Lead::first()->reference_no);
        Mail::assertQueued(LeadAcknowledgement::class, 1);
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post('/start-project', $this->payload(['website' => 'http://spam.example']))->assertSessionHasErrors('website');
        $this->assertSame(0, Lead::count());
    }

    public function test_photos_are_stored_privately_with_metadata_stripped(): void
    {
        // Build a JPEG with an EXIF/GPS-style APP1 segment injected.
        $img = imagecreatetruecolor(400, 300);
        ob_start(); imagejpeg($img); $jpeg = ob_get_clean();
        $exif = "\xFF\xE1".pack('n', 2 + 6 + 14)."Exif\x00\x00".'GPSLatitude33!';
        $withExif = substr($jpeg, 0, 2).$exif.substr($jpeg, 2);
        $file = UploadedFile::fake()->createWithContent('kitchen.jpg', $withExif);

        $this->post('/start-project', $this->payload(['photos' => [$file]]))->assertRedirect('/start-project/received');

        $att = Attachment::firstOrFail();
        $this->assertTrue($att->metadata_stripped);
        $this->assertStringStartsWith('leads/', $att->path);
        $this->assertStringNotContainsString('kitchen', $att->path, 'Stored filename must be random');
        $stored = Storage::disk('local')->get($att->path);
        $this->assertStringNotContainsString('GPSLatitude', $stored);
        $this->assertStringNotContainsString('Exif', $stored);
    }

    public function test_non_image_and_executable_uploads_are_rejected(): void
    {
        $php = UploadedFile::fake()->createWithContent('shell.php.jpg', '<?php echo "x"; ?>');
        $pdf = UploadedFile::fake()->create('plan.pdf', 50, 'application/pdf');

        $this->post('/start-project', $this->payload(['photos' => [$php]]))->assertSessionHasErrors('photos.0');
        $this->post('/start-project', $this->payload(['photos' => [$pdf]]))->assertSessionHasErrors('photos.0');
        $this->assertSame(0, Lead::count());
        $this->assertSame(0, Attachment::count());
    }

    public function test_too_many_photos_are_rejected(): void
    {
        $files = array_map(fn ($i) => UploadedFile::fake()->image("p{$i}.jpg"), range(1, 9));
        $this->post('/start-project', $this->payload(['photos' => $files]))->assertSessionHasErrors('photos');
    }

    public function test_inquiries_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/start-project', $this->payload(['email' => "p{$i}@example.com", 'description' => "Unique project description number {$i} for testing."]));
        }
        $this->post('/start-project', $this->payload(['email' => 'p9@example.com']))->assertStatus(429);
    }

    public function test_received_page_requires_a_submission(): void
    {
        $this->get('/start-project/received')->assertRedirect('/start-project');
    }

    public function test_consent_history_is_append_only(): void
    {
        $this->post('/start-project', $this->payload());
        $this->expectException(\LogicException::class);
        ContactConsent::first()->update(['granted' => false]);
    }
}
