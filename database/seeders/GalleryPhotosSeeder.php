<?php

namespace Database\Seeders;

use App\Models\PortfolioAsset;
use App\Models\PortfolioProject;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Adds every photo from the owner's website gallery folder (December 2026) that wasn't on the site yet.
 * Safe to re-run: a photo already in the database (by file) is skipped, a project that exists keeps its
 * text, and roles are only corrected where they still hold the original seeded value.
 */
class GalleryPhotosSeeder extends Seeder
{
    public const PROJECTS = [
        'white-oak-floors' => ['White Oak Floors & Subfloor Repair', 'Flooring', '2024–2025',
            'Old floors torn out, rotted subfloor and joists repaired, and new white oak flooring laid through the main rooms.',
            "The old floors came up and the subfloor underneath turned out to have rot, so joists and subfloor were repaired first. New white oak flooring was then laid through the living room, hallway and kitchen.\n\nDone in the owner's own home."],
        'primary-bath' => ['Bathroom Remodel', 'Remodeling', '2025',
            'A dated drop-in tub replaced with a freestanding tub, new tile floor and finishes.',
            "The old tub and surround were removed down to the studs and the room rebuilt around a freestanding tub. Plumbing and electrical were done by licensed trades.\n\nDone in the owner's own home."],
        'interior-french-doors' => ['Interior French Doors', 'Doors & Trim', '2025',
            'A pair of glass-panel French doors framed in and trimmed out.',
            "Opening framed, French doors hung and cased.\n\nDone in the owner's own home."],
        'raised-garden-bed' => ['Raised Garden Bed', 'Outdoor', '2026',
            'A long raised bed built to follow the slope of the yard.',
            "Frame built and levelled along a slope.\n\nDone in the owner's own home."],
        'laundry-room' => ['Laundry Room', 'Remodeling', '2026',
            'Laundry room refreshed with new plank flooring and trim.',
            "New flooring and trim.\n\nDone in the owner's own home."],
    ];

    /** [file stem under images/portfolio, role, before/after pair, description, caption] by project slug */
    public const PHOTOS = [
        'white-oak-floors' => [
            ['white-oak-floor', 'cover', null, 'Finished white oak floor in a sunlit room', null],
            ['floors-before-room', 'before', null, 'Room with the old worn floor before the new flooring', null],
            ['floors-before-living', 'before', 'floors', 'Living room with the old dark wood floor', 'Before'],
            ['floors-before-fireplace', 'before', 'fireplace', 'Fireplace wall with the old dark wood floor', 'Before'],
            ['subfloor-rot', 'process', null, 'Rotted subfloor and joist found under the old floor', 'Rot found under the old floor'],
            ['floors-demo', 'process', null, 'Old flooring torn out down to the subfloor', null],
            ['subfloor-repair', 'process', null, 'Subfloor and joists being repaired', null],
            ['tile-removal', 'process', null, 'Old tile being removed with a floor scraper', null],
            ['underlayment', 'process', null, 'Underlayment down and the first boards in the hallway', null],
            ['flooring-acclimating', 'process', null, 'Stack of white oak flooring acclimating before installation', null],
            ['flooring-install', 'process', null, 'White oak boards being racked out and nailed', null],
            ['flooring-install-hall', 'process', null, 'Flooring going in down the hallway', null],
            ['flooring-install-room', 'process', null, 'White oak flooring going in across the room', null],
            ['floors-after-living', 'after', 'floors', 'Living room with the new white oak floor', 'After'],
            ['floors-after-hall', 'detail', null, 'New white oak floor running through the hallway', null],
            ['floors-after-doors', 'detail', null, 'White oak floor leading to French doors', null],
            ['floors-after-fireplace-wide', 'detail', null, 'Living room with the new floor and fireplace', null],
            ['floors-after-fireplace', 'after', 'fireplace', 'Fireplace wall with the new white oak floor', 'After'],
            ['floors-into-kitchen', 'detail', null, 'White oak floor running into the kitchen', null],
        ],
        'stair-rebuild-owners-home' => [
            ['stairs-original', 'before', 'stairs', 'Original staircase with a green carpet runner and dark stained railing', 'Before: original staircase'],
            ['stairs-railing-progress', 'process', null, 'New black balusters and white risers going in', 'Railing and risers in progress'],
            ['stairs-finished', 'detail', null, 'Finished staircase with black balusters and stained treads', null],
        ],
        'primary-bath' => [
            ['bath-before', 'before', null, 'Old drop-in tub before the bathroom remodel', 'Before'],
            ['bath-demo', 'process', null, 'Bathroom opened up to the studs during demolition', null],
            ['bath-tub-after', 'cover', null, 'Freestanding tub in the remodeled bathroom', null],
            ['bath-after', 'after', null, 'Remodeled bathroom with a freestanding tub and tile floor', 'After'],
            ['bath-finished', 'detail', null, 'Finished bathroom with the freestanding tub and a wall light', null],
        ],
        'interior-french-doors' => [
            ['french-doors', 'after', null, 'New interior French doors with glass panels', null],
            ['french-doors-trim', 'detail', null, 'French doors trimmed out before the new floor', null],
        ],
        'founder-kitchen-transformation' => [
            ['sink-base-framing', 'process', null, 'Farmhouse sink base being framed into the cabinet run', 'Framing the sink base'],
            ['sink-base-face-frame', 'process', null, 'Face frame going on around the farmhouse sink base', null],
            ['butcher-block-install', 'process', null, 'White oak butcher block counters going in around the kitchen', 'Butcher block going in'],
            ['sink-in-butcher-block', 'detail', null, 'Farmhouse sink set into the white oak butcher block', null],
            ['island-top-install', 'process', null, 'Island with its new butcher block top during the remodel', null],
            ['dishwasher-run', 'process', null, 'Butcher block run beside the dishwasher with open cabinet bays below', null],
            ['hood-frame-start', 'process', null, 'First frame for the range hood surround in the shop', 'Hood frame, day one'],
            ['hood-shell-beadboard', 'process', null, 'Range hood shell sheathed in beadboard with a cedar band, on the bench', null],
            ['hood-installed', 'process', null, 'Range hood surround installed above the range before the cabinets were finished', 'Hood installed'],
            ['hood-and-open-shelves', 'process', null, 'Hood over the range beside open shelving during the remodel', null],
            ['soffit-opened', 'process', null, 'Old soffit opened up so the cabinets could run to the ceiling', 'Soffit opened up'],
            ['ceiling-framing', 'process', null, 'Ceiling framing and ductwork reworked over the kitchen', null],
            ['cabinet-boxes', 'process', null, 'New cabinet boxes assembled in the shop', 'New boxes in the shop'],
            ['cabinet-boxes-glueup', 'process', null, 'Cabinet boxes and panels being glued up in the shop', null],
            ['upper-extension', 'process', null, 'Upper cabinet extended up to the ceiling', 'Uppers extended to the ceiling'],
            ['open-uppers', 'process', null, 'Kitchen with extended upper cabinets before doors', null],
            ['corner-uppers', 'process', null, 'Corner upper cabinets extended to the ceiling before doors', null],
            ['kitchen-progress-wide', 'process', null, 'Kitchen mid-remodel with the hood, extended uppers and butcher block', null],
            ['drawer-opening', 'process', null, 'Drawer opening framed under the butcher block', null],
            ['hood-with-extensions', 'process', null, 'Hood surround between extended upper cabinets before paint', null],
            ['kitchen-progress-hood', 'process', null, 'Range wall with the hood and open upper cabinets before doors', null],
            ['kitchen-progress-corner', 'process', null, 'Corner of the kitchen with open uppers before doors', null],
            ['beadboard-stock', 'process', null, 'Beadboard panels and frame stock ready for the doors', 'Door stock'],
            ['door-parts', 'process', null, 'Door rails and stiles cut and stacked in the shop', null],
            ['beadboard-door-glueup', 'process', null, 'Beadboard cabinet door after glue-up', null],
            ['drawer-box', 'process', null, 'White drawer box with a built-in divider', null],
            ['open-shelf-cabinet', 'process', null, 'Open shelf cabinet being fitted beside the window', null],
            ['led-channel', 'process', null, 'Under-cabinet light channel cut to length on the butcher block', 'Under-cabinet lighting'],
            ['led-drivers', 'process', null, 'Under-cabinet lighting drivers laid out before installation', null],
            ['kitchen-finished-range', 'detail', null, 'Finished kitchen with the hood, range and farmhouse sink', null],
            ['kitchen-corner-finished', 'detail', null, 'Finished corner with glass-front uppers and white oak counters', null],
            ['sink-wall-finished', 'detail', null, 'Sink wall with glass-front uppers and beadboard doors', null],
            ['kitchen-finished-fridge', 'detail', null, 'Finished kitchen from the doorway, with the refrigerator, range and hood', null],
            ['glass-uppers-lit', 'detail', null, 'Lit glass-front upper cabinets beside beadboard doors', null],
            ['hood-and-glass-uppers', 'detail', null, 'Range hood beside beadboard and glass-front cabinets', null],
            ['fridge-and-hood', 'detail', null, 'Refrigerator surround beside the range and hood', null],
            ['reeded-uppers-counter', 'detail', null, 'Reeded glass uppers over the butcher block counter', null],
            ['pot-filler-backsplash', 'detail', null, 'Pot filler and white hexagon tile under the hood', 'Pot filler under the hood'],
            ['cabinet-end-panel', 'detail', null, 'Beadboard cabinet end beside the range', null],
        ],
        'reclaimed-headboard-bed' => [
            ['headboard-bedroom', 'detail', null, 'Reclaimed wood headboard and platform bed in a bright bedroom', null],
        ],
        'raised-garden-bed' => [
            ['raised-garden-bed', 'after', null, 'Long raised garden bed framed along a slope', null],
        ],
        'laundry-room' => [
            ['laundry-after', 'after', null, 'Laundry room with new plank flooring', null],
            ['laundry-washer', 'detail', null, 'Laundry room with new flooring beside the washer and dryer', null],
        ],
    ];

    public function run(): void
    {
        // New projects are created once; after that, a project the owner deleted stays deleted.
        $firstRun = ! Setting::where('key', 'seeded.gallery_photos')->exists();
        $sort = (int) PortfolioProject::max('sort');
        foreach ($firstRun ? self::PROJECTS : [] as $slug => [$title, $category, $year, $summary, $scope]) {
            PortfolioProject::firstOrCreate(['slug' => $slug], [
                'title' => $title, 'category' => $category, 'year' => $year, 'summary' => $summary, 'scope_text' => $scope,
                'is_personal_project' => true, 'consent_on_file' => false, 'featured' => false, 'sort' => ++$sort, 'published' => true,
            ]);
        }

        foreach (self::PHOTOS as $slug => $photos) {
            $project = PortfolioProject::where('slug', $slug)->first();
            if (! $project) {
                continue; // the owner deleted this project: leave it gone
            }
            $next = (int) $project->assets()->max('sort');
            $hasCover = $project->assets()->where('role', 'cover')->exists();
            foreach ($photos as [$file, $role, $pair, $alt, $caption]) {
                $base = 'images/portfolio/'.$file;
                if (PortfolioAsset::where('base_path', $base)->exists()) {
                    continue;
                }
                if ($role === 'cover' && $hasCover) {
                    $role = 'detail';
                }
                $size = @getimagesize(public_path($base.'-960.webp')) ?: [null, null];
                $project->assets()->create(['base_path' => $base, 'alt_text' => $alt, 'caption' => $caption, 'role' => $role,
                    'pair_key' => $pair, 'width' => $size[0], 'height' => $size[1], 'sort' => ++$next]);
                $hasCover = $hasCover || $role === 'cover';
            }
        }

        // The stair project's first "before" was a mid-project photo; the real before is stairs-original.
        PortfolioAsset::where('base_path', 'images/portfolio/stairs-before')->where('role', 'before')
            ->update(['role' => 'process', 'pair_key' => null]);
        PortfolioAsset::where('base_path', 'images/portfolio/stairs-before')->where('caption', 'Before: original staircase')
            ->update(['caption' => 'Treads and risers in progress']);
        // Put the real before first in its project.
        PortfolioAsset::where('base_path', 'images/portfolio/stairs-original')->update(['sort' => 0]);

        Setting::updateOrCreate(['key' => 'seeded.gallery_photos'], ['value' => now()->toDateString()]);
    }
}
