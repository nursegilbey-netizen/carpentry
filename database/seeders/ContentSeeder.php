<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\ServiceArea;
use Illuminate\Database\Seeder;

/**
 * Draft launch content. Creates rows only when missing, so re-running never overwrites
 * anything the owner has edited in the admin.
 * Everything here is owner-reviewable in the admin before launch.
 * Prices are seeded from spec §7 but price_published stays false until the owner approves.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->services();
        $this->areas();
        $this->faqs();
        $this->portfolio();
    }

    private function services(): void
    {
        $rows = [
            ['kitchen-transformations', 'Kitchen Transformations', 'Keep the cabinet boxes that are sound and change everything you see: new doors and drawer fronts, extensions to the ceiling, added cabinets, and a painted or stained finish.', 750000, true,
                "Most kitchens don't need to be torn out. Solid cabinet boxes can be extended, re-faced and joined by new pieces built to match, so the room looks new without the cost or dust of a full replacement.",
                ['Assessment of which cabinets are worth keeping', 'Upper extensions to the ceiling', 'New matching cabinets where the layout needs them', 'Shop-built doors and drawer fronts', 'Coordinated finish through a finishing partner'],
                ['Plumbing, electrical or gas work', 'Countertop fabrication in stone or quartz', 'Structural changes to walls']],
            ['range-hood-surrounds', 'Range Hood Surrounds', 'A built hood that becomes the focal point of the kitchen, sized around your insert and finished to match the room.', 150000, true,
                'A custom surround is built around a purchased ventilation insert. Shape, trim band and finish are drawn for your ceiling height and cabinet layout before anything is cut.',
                ['Design drawing sized to your insert', 'Framed, paint-grade or stain-grade shell', 'Solid wood trim band options', 'Installation and scribing to walls and ceiling'],
                ['Supplying or wiring the vent insert', 'Duct runs through walls or roof']],
            ['built-ins', 'Built-ins & Storage', 'Bookcases, window seats, mudroom lockers and pantry storage built to the wall they live on.', 350000, true,
                'Built-ins are drawn to the exact space, so they meet walls, floors and ceilings that are rarely square. Each one starts with a measured drawing you approve.',
                ['Measured design drawing', 'Cabinet boxes, shelving, benches and lockers', 'Scribed installation', 'Finish through a finishing partner'],
                ['Electrical for lighting beyond plug-in fixtures', 'Wall removal or framing changes']],
            ['coffee-bars', 'Coffee & Beverage Bars', 'A dedicated station with base cabinets, open shelving and a work surface, built to match your kitchen.', 300000, false,
                'A coffee bar is a small project with a large effect, and a good way to try custom work before a larger room.',
                ['Base and wall cabinets', 'Open shelving', 'Wood work surface'],
                ['Plumbing for sinks or water lines']],
            ['fireplace-built-ins', 'Fireplace Built-ins', 'Cabinets and shelving flanking the fireplace, with optional mantel and surround trim.', 400000, false,
                'Flanking built-ins balance a fireplace wall and add closed storage below with display shelving above.',
                ['Flanking base cabinets and shelving', 'Mantel and surround trim', 'Installation'],
                ['Gas, firebox or chimney work']],
            ['office-cabinetry', 'Home Office Cabinetry', 'Desks, file storage and shelving built around the way you work.', 450000, false,
                'A built office replaces mismatched furniture with storage that fits the room and the equipment in it.',
                ['Desk surfaces and file drawers', 'Upper storage and shelving', 'Cable management openings'],
                ['Network or electrical wiring']],
            ['architectural-trim', 'Architectural Trim & Stairs', 'Wainscoting, beadboard, coffered details, stair treads and casing that give a room its finish.', null, true,
                'Trim work sets the character of a house. Stair treads and risers, wall paneling, casing and crown are cut and fitted on site.',
                ['Wall paneling, wainscoting and beadboard', 'Stair treads, risers and nosing', 'Door and window casing', 'Crown and base moulding'],
                ['Structural stair repairs', 'Railing systems that require engineering']],
            ['custom-furniture', 'Custom Furniture', 'Tables, consoles and case pieces built in solid wood, by selective commission.', null, false,
                'Furniture commissions are taken selectively, between larger projects.',
                ['Design sketch and wood selection', 'Solid-wood construction with traditional joinery'],
                ['Upholstery']],
        ];

        $cards = [
            'kitchen-transformations' => 'images/portfolio/kitchen-after', 'range-hood-surrounds' => 'images/portfolio/hood-detail',
            'built-ins' => 'images/portfolio/reeded-glass-door', 'coffee-bars' => 'images/portfolio/butcher-block',
            'architectural-trim' => 'images/portfolio/stairs-after', 'custom-furniture' => 'images/portfolio/console-table-front',
        ];
        foreach ($rows as $i => [$slug, $title, $summary, $cents, $featured, $body, $inc, $exc]) {
            // Fill a card image for existing rows only if the owner has not chosen one.
            Service::where('slug', $slug)->whereNull('card_image')->update(['card_image' => $cards[$slug] ?? null]);
            Service::firstOrCreate(['slug' => $slug], [
                'card_image' => $cards[$slug] ?? null,
                'title' => $title, 'summary' => $summary, 'body' => $body,
                'inclusions' => $inc, 'exclusions' => $exc,
                'starting_price_cents' => $cents, 'price_published' => false,
                'featured' => $featured, 'sort' => $i, 'published' => true,
            ]);
        }
    }

    private function areas(): void
    {
        // ZIPs are a starting list for the "outside service area" flag; the owner should verify them in the admin.
        $areas = [
            ['McDonough', 'primary', ['30252', '30253']], ['Ola', 'primary', ['30252']],
            ['Stockbridge & Eagles Landing', 'primary', ['30281']], ['Locust Grove', 'primary', ['30248']],
            ['Fayetteville', 'selective', ['30214', '30215']], ['Peachtree City', 'selective', ['30269']],
            ['Senoia', 'selective', ['30276']], ['Tyrone', 'selective', ['30290']],
        ];
        foreach ($areas as $i => [$name, $tier, $zips]) {
            ServiceArea::firstOrCreate(['name' => $name], ['tier' => $tier, 'zips' => $zips, 'sort' => $i, 'published' => true]);
        }
    }

    private function faqs(): void
    {
        $faqs = [
            ['Do you only replace whole kitchens?', 'No. Most kitchen work here keeps sound cabinet boxes and transforms them: new doors, extensions, added cabinets and a new finish. Full replacements are taken selectively.'],
            ['How does pricing work?', 'Every project is priced from measurements and a written scope. After a consultation you receive an itemized proposal. Nothing is binding until you accept a written proposal.'],
            ['Do you handle plumbing, electrical or structural work?', 'No. Gilbey Carpentry handles the woodwork. If a project needs plumbing, electrical or structural changes, you will need a licensed trade for that part.'],
            ['Who does the finishing?', 'Painting and finishing are coordinated with a finishing partner, so the finish matches the quality of the build.'],
            ['How soon can you start?', 'Projects are scheduled one at a time. Your reply will include the current lead time.'],
            ['What areas do you serve?', 'McDonough, Ola, Stockbridge, Eagles Landing and Locust Grove first; Fayetteville, Peachtree City, Senoia and Tyrone selectively. Projects farther into the Atlanta area are considered case by case.'],
            ['What should I send with my inquiry?', 'A few photos of the space, rough dimensions if you have them, and what you want the room to do. Unknown dimensions or budget are fine.'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::firstOrCreate(['question' => $q], ['answer' => $a, 'sort' => $i, 'published' => true]);
        }
    }

    private function portfolio(): void
    {
        $base = 'images/portfolio/';
        $projects = [
            [
                'slug' => 'founder-kitchen-transformation', 'title' => 'Kitchen Transformation, Owner\'s Home', 'category' => 'Kitchens', 'year' => '2024–2026', 'featured' => true,
                'summary' => 'Dark original cabinets kept, extended and transformed, with new cabinets, beadboard doors, a cedar-banded range hood and white oak butcher block.',
                'scope' => "The existing cabinet boxes were sound, so they stayed. Upper cabinets were extended toward the ceiling and new cabinets were built to match. Every door was replaced with shop-built beadboard and reeded-glass doors. The custom range hood was framed and sheathed in the shop and finished with a cedar trim band. Butcher block counters are white oak, cut, routed and oiled on site. The room also received white oak flooring.\n\nThis is the owner's own home.",
                'assets' => [
                    ['kitchen-before', 'Original dark wood kitchen cabinets with worn counters before the transformation', 'Before: original cabinets', 'before', 'kitchen'],
                    ['kitchen-after', 'Finished kitchen with painted cabinets, glass upper doors, farmhouse sink and white oak butcher block', 'After: same kitchen, cabinets retained and transformed', 'after', 'kitchen'],
                    ['kitchen-hero', 'Painted kitchen at dusk with under-cabinet lighting, glass-front uppers and a built range hood', null, 'cover', null],
                    ['kitchen-hood-wall', 'Range hood wall with beadboard hood, cedar trim band and flanking cabinets', null, 'detail', null],
                    ['hood-framing', 'Range hood frame being built in the shop', 'Hood framing in the shop', 'process', null],
                    ['hood-shell', 'Range hood shell sheathed in beadboard with cedar band, before installation', 'Shell complete, ready for install', 'process', null],
                    ['hood-detail', 'Close view of the cedar trim band on the range hood above a pot filler', 'Cedar trim band', 'detail', null],
                    ['hood-glass-doors', 'Range hood beside reeded-glass cabinet doors', null, 'detail', null],
                    ['doors-in-progress', 'Shop-built cabinet doors laid out during fabrication', 'Doors during fabrication', 'process', null],
                    ['beadboard-door-detail', 'Beadboard cabinet door and drawer front with black bar pulls', 'Beadboard doors', 'detail', null],
                    ['reeded-glass-door', 'Reeded glass cabinet door with a black bar pull', 'Reeded glass uppers', 'detail', null],
                    ['butcher-block', 'White oak butcher block island top', 'White oak butcher block', 'detail', null],
                    ['island-and-floor', 'Kitchen island with white oak butcher block over white oak flooring', null, 'detail', null],
                ],
            ],
            [
                'slug' => 'stair-rebuild-owners-home', 'title' => 'Stair Treads & Risers, Owner\'s Home', 'category' => 'Trim & Stairs', 'year' => '2025–2026', 'featured' => true,
                'summary' => 'A dark, carpeted staircase opened up with stained treads, painted risers and stringer.',
                'scope' => "New treads and risers were fitted to the existing stair, with painted risers and stringer.\n\nThis is the owner's own home.",
                'assets' => [
                    ['stairs-before', 'Original staircase with dark stained railing and green carpet runner', 'Before: original staircase', 'before', 'stairs'],
                    ['stairs-after', 'Finished staircase with stained treads and white risers', 'After', 'after', 'stairs'],
                ],
            ],
            [
                'slug' => 'trestle-console-table', 'title' => 'Red Oak Trestle Console', 'category' => 'Furniture', 'year' => '2019', 'featured' => true,
                'summary' => 'A long, narrow console with an X-braced trestle base, built to sit against a kitchen bar.',
                'scope' => "Solid red oak top and X-braced trestle base, stained and finished. Sized to run the length of a kitchen bar.\n\nBuilt for the owner's home.",
                'assets' => [
                    ['console-table-front', 'Long red oak console table with X-braced legs against a kitchen bar', null, 'after', null],
                    ['console-table-angle', 'Angled view of the red oak console table showing the trestle base', null, 'detail', null],
                ],
            ],
            [
                'slug' => 'oak-stair-treads-2019', 'title' => 'Red Oak Stair Treads', 'category' => 'Trim & Stairs', 'year' => '2019', 'featured' => false,
                'summary' => 'Carpeted stairs converted to stained red oak treads with white risers.',
                'scope' => "Carpet removed and replaced with red oak treads and white risers, fitted to the existing stair.\n\nThe owner's previous home.",
                'assets' => [
                    ['oak-stairs-2019', 'Staircase with stained red oak treads, white risers and turned newel post', null, 'after', null],
                    ['oak-stairs-2019-detail', 'Lower stair treads and newel post in red oak', null, 'detail', null],
                ],
            ],
            [
                'slug' => 'reclaimed-wood-dresser', 'title' => 'Reclaimed-Wood Dresser', 'category' => 'Furniture', 'year' => '2018', 'featured' => false,
                'summary' => 'A six-drawer dresser faced in reclaimed boards, built on a solid frame.',
                'scope' => "Frame-and-panel case with reclaimed board faces and drawers.\n\nBuilt for the owner's home.",
                'assets' => [
                    ['reclaimed-dresser', 'Reclaimed wood dresser with a plant on top', null, 'after', null],
                    ['reclaimed-dresser-angle', 'Wide view of the reclaimed wood dresser', null, 'detail', null],
                ],
            ],
            [
                'slug' => 'crib-and-changing-dresser', 'title' => 'Crib & Changing Dresser', 'category' => 'Furniture', 'year' => '2009', 'featured' => false,
                'summary' => 'A matching crib with under-drawers and a changing dresser, with dovetailed drawer boxes.',
                'scope' => "Solid wood crib with storage drawers and a matching changing dresser with cabinet. Drawer boxes are dovetailed and run on full-extension slides.\n\nBuilt for the owner's family.",
                'assets' => [
                    ['crib', 'Solid wood crib with two storage drawers beneath', null, 'after', null],
                    ['changing-dresser', 'Matching changing dresser with three drawers and a side cabinet', null, 'detail', null],
                    ['dovetail-drawer', 'Open drawer showing dovetail joinery and a full-extension slide', 'Dovetailed drawer box', 'detail', null],
                ],
            ],
        ];

        foreach ($projects as $i => $p) {
            if (PortfolioProject::where('slug', $p['slug'])->exists()) {
                continue; // owner may have edited text or photos
            }
            $project = PortfolioProject::create(['slug' => $p['slug'],
                'title' => $p['title'], 'summary' => $p['summary'], 'scope_text' => $p['scope'],
                'year' => $p['year'], 'category' => $p['category'],
                'is_personal_project' => true, 'consent_on_file' => false,
                'featured' => $p['featured'], 'sort' => $i, 'published' => true,
            ]);
            foreach ($p['assets'] as $j => [$file, $alt, $caption, $role, $pair]) {
                $size = @getimagesize(public_path($base.$file.'-960.webp')) ?: [null, null];
                $project->assets()->create([
                    'base_path' => $base.$file, 'alt_text' => $alt, 'caption' => $caption,
                    'role' => $role, 'pair_key' => $pair, 'width' => $size[0], 'height' => $size[1], 'sort' => $j,
                ]);
            }
        }
    }
}
