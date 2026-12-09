<?php

/*
 | Guided questions for the project planner, keyed by service slug.
 | Every question is optional and always offers "Not sure". Option keys are what is stored;
 | labels are what the customer sees. `icon` names an SVG in resources/views/planner/icons.
 | `measure.parts` lists what to measure, in order. Each part:
 |   mode     room  -> length × width × ceiling height (a space)
 |            piece -> width × height × depth (something built)
 |   item     label for one measured thing ("Kitchen", "Wall", "Fireplace")
 |   multiple true shows "Add another"; add_label is its button text; max caps the count (default 6)
 |   fields   optional per-field label overrides, keyed length|width|height|depth (false hides a field)
 |   intro    optional one-line instruction above the part
 |   words    optional wording for the summary, e.g. ['width' => 'long'] so a countertop reads "9′ long"
 | A question with 'type' => 'counts' asks for rough numbers (e.g. cabinets, doors, drawers).
 | `photo_tip` tells the customer which photos help most for this kind of project.
 */
$unsure = ['unsure' => ['label' => 'Not sure yet', 'icon' => 'unsure']];
$finish = ['key' => 'finish', 'label' => 'Finish', 'options' => [
    'painted' => ['label' => 'Painted', 'icon' => 'finish-painted'],
    'stained' => ['label' => 'Stained wood', 'icon' => 'finish-stained'],
    'mixed' => ['label' => 'Painted with wood accents', 'icon' => 'finish-mixed'],
] + $unsure];

return [
    'range-hood-surrounds' => ['measure' => ['parts' => [['mode' => 'piece', 'item' => 'Hood area', 'fields' => ['width' => 'Width between cabinets', 'height' => 'Countertop to ceiling', 'depth' => false]]]], 'photo_tip' => 'Stand in the middle of the kitchen and photograph the whole wall above your range, ceiling included.', 'questions' => [
        ['key' => 'hood_shape', 'label' => 'Hood shape', 'options' => [
            'box' => ['label' => 'Straight box', 'icon' => 'hood-box'],
            'tapered' => ['label' => 'Tapered', 'icon' => 'hood-tapered'],
            'curved' => ['label' => 'Curved', 'icon' => 'hood-curved'],
        ] + $unsure],
        ['key' => 'insert_width', 'label' => 'Vent insert width', 'options' => [
            '30' => ['label' => '30″'], '36' => ['label' => '36″'], '48' => ['label' => '48″'], 'other' => ['label' => 'Other'],
        ] + $unsure],
        ['key' => 'insert_owned', 'label' => 'Do you already have the vent insert?', 'options' => [
            'yes' => ['label' => 'Yes'], 'no' => ['label' => 'Not yet'],
        ] + $unsure],
        $finish,
    ]],
    'kitchen-transformations' => ['measure' => ['parts' => [
        ['mode' => 'room', 'item' => 'Kitchen'],
        ['mode' => 'piece', 'item' => 'Countertop section', 'multiple' => true, 'add_label' => 'Add another countertop section', 'intro' => 'Countertops, if they are part of the project: each straight run separately.', 'fields' => ['width' => 'Length', 'height' => false, 'depth' => 'Depth (front to back)'], 'words' => ['width' => 'long']],
    ]], 'photo_tip' => 'One photo of each wall of cabinets, standing back as far as you can, plus a close-up of a door and a drawer.', 'questions' => [
        ['key' => 'counts', 'type' => 'counts', 'label' => 'Roughly how many? (count what you see; a guess is fine)', 'fields' => ['cabinets' => 'Cabinets', 'doors' => 'Doors', 'drawers' => 'Drawers']],
        ['key' => 'keep_boxes', 'label' => 'Keep your existing cabinet boxes?', 'options' => [
            'all' => ['label' => 'Keep them all'], 'some' => ['label' => 'Keep some'], 'none' => ['label' => 'Replace them'],
        ] + $unsure],
        ['key' => 'extend_up', 'label' => 'Extend upper cabinets toward the ceiling?', 'options' => [
            'yes' => ['label' => 'Yes', 'icon' => 'extend-yes'], 'no' => ['label' => 'No', 'icon' => 'extend-no'],
        ] + $unsure],
        ['key' => 'door_style', 'label' => 'Door style', 'options' => [
            'shaker' => ['label' => 'Shaker', 'icon' => 'door-shaker'],
            'beadboard' => ['label' => 'Beadboard', 'icon' => 'door-beadboard'],
            'slab' => ['label' => 'Flat slab', 'icon' => 'door-slab'],
            'glass' => ['label' => 'Some glass', 'icon' => 'door-glass'],
        ] + $unsure],
        $finish,
    ]],
    'built-ins' => ['measure' => ['parts' => [['mode' => 'piece', 'item' => 'Wall', 'multiple' => true, 'add_label' => 'Add another wall', 'intro' => 'Measure each wall where a built-in will go.', 'fields' => ['width' => 'Wall space wide', 'height' => 'Height available']]]], 'photo_tip' => 'One photo of each wall where a built-in will go, standing back far enough to see floor and ceiling.', 'questions' => [
        ['key' => 'builtin_type', 'label' => 'What kind of built-in?', 'options' => [
            'bookcase' => ['label' => 'Bookcases', 'icon' => 'bookcase'], 'window_seat' => ['label' => 'Window seat', 'icon' => 'window-seat'],
            'lockers' => ['label' => 'Mudroom lockers', 'icon' => 'lockers'], 'pantry' => ['label' => 'Pantry storage', 'icon' => 'pantry'],
            'other' => ['label' => 'Something else'],
        ]],
        ['key' => 'storage', 'label' => 'Open or closed storage?', 'options' => [
            'open' => ['label' => 'Open shelves'], 'closed' => ['label' => 'Doors'], 'mix' => ['label' => 'A mix'],
        ] + $unsure],
        $finish,
    ]],
    'coffee-bars' => ['measure' => ['parts' => [['mode' => 'piece', 'item' => 'Coffee bar', 'fields' => ['width' => 'Wall space wide', 'height' => 'Floor to ceiling']]]], 'photo_tip' => 'A straight-on photo of the wall where the coffee bar will go.', 'questions' => [
        ['key' => 'uppers', 'label' => 'Above the counter', 'options' => [
            'shelves' => ['label' => 'Open shelves'], 'cabinets' => ['label' => 'Wall cabinets'], 'none' => ['label' => 'Nothing'],
        ] + $unsure],
        $finish,
    ]],
    'fireplace-built-ins' => ['measure' => ['parts' => [
        ['mode' => 'piece', 'item' => 'Fireplace', 'intro' => 'The fireplace itself: the full surround, brick or stone included.', 'fields' => ['width' => 'Fireplace width', 'height' => 'Fireplace height', 'depth' => 'How far it sticks out from the wall']],
        ['mode' => 'piece', 'item' => 'Side', 'multiple' => true, 'max' => 2, 'add_label' => 'Add the other side', 'intro' => 'The wall space beside the fireplace where cabinets or shelves will go.', 'fields' => ['width' => 'Wall space beside fireplace', 'height' => 'Floor to ceiling', 'depth' => 'Depth you would like (if known)']],
    ]], 'photo_tip' => 'One photo straight on of the whole fireplace wall, then one of each side.', 'questions' => [
        ['key' => 'sides', 'label' => 'Which sides of the fireplace?', 'options' => ['both' => ['label' => 'Both sides'], 'one' => ['label' => 'One side']] + $unsure],
        ['key' => 'layout', 'label' => 'Layout', 'options' => [
            'shelves_over_cabinets' => ['label' => 'Shelves over cabinets', 'icon' => 'bookcase'],
            'all_shelves' => ['label' => 'Shelves only'], 'all_cabinets' => ['label' => 'Cabinets only'],
        ] + $unsure],
        ['key' => 'mantel', 'label' => 'New mantel or surround trim?', 'options' => ['yes' => ['label' => 'Yes'], 'no' => ['label' => 'No']] + $unsure],
        $finish,
    ]],
    'office-cabinetry' => ['measure' => ['parts' => [['mode' => 'piece', 'item' => 'Wall', 'multiple' => true, 'add_label' => 'Add another wall', 'fields' => ['width' => 'Wall width', 'height' => 'Floor to ceiling', 'depth' => false]]]], 'photo_tip' => 'One photo of each wall that will get cabinetry.', 'questions' => [
        ['key' => 'workspaces', 'label' => 'Desk spaces', 'options' => ['1' => ['label' => 'One person'], '2' => ['label' => 'Two people']] + $unsure],
        ['key' => 'storage', 'label' => 'Storage needed', 'options' => ['files' => ['label' => 'File drawers'], 'shelves' => ['label' => 'Shelves'], 'both' => ['label' => 'Both']] + $unsure],
        $finish,
    ]],
    'architectural-trim' => ['measure' => ['parts' => [['mode' => 'room', 'item' => 'Room', 'multiple' => true, 'add_label' => 'Add another room']]], 'photo_tip' => 'Photos of each room or the staircase, plus a close-up of any existing trim you want matched.', 'questions' => [
        ['key' => 'trim_type', 'label' => 'What kind of trim work? (choose any)', 'multiple' => true, 'options' => [
            'paneling' => ['label' => 'Wainscoting / beadboard', 'icon' => 'paneling'], 'stairs' => ['label' => 'Stair treads', 'icon' => 'stairs'],
            'casing' => ['label' => 'Door / window casing'], 'crown' => ['label' => 'Crown moulding'], 'coffered' => ['label' => 'Coffered ceiling'],
        ]],
        ['key' => 'rooms', 'label' => 'How many rooms or areas?', 'options' => ['1' => ['label' => 'One'], '2_3' => ['label' => '2–3'], '4_plus' => ['label' => '4 or more']] + $unsure],
    ]],
    'custom-furniture' => ['measure' => ['parts' => [['mode' => 'piece', 'item' => 'Piece', 'fields' => ['width' => 'Length or width', 'height' => 'Height', 'depth' => 'Depth']]]], 'photo_tip' => 'A photo of the spot where it will go, and any picture of a piece you like.', 'questions' => [
        ['key' => 'piece', 'label' => 'What piece?', 'options' => [
            'table' => ['label' => 'Table'], 'console' => ['label' => 'Console'], 'bed' => ['label' => 'Bed / headboard'], 'case' => ['label' => 'Dresser / cabinet'], 'other' => ['label' => 'Something else'],
        ]],
        ['key' => 'wood', 'label' => 'Wood', 'options' => [
            'oak' => ['label' => 'Oak'], 'walnut' => ['label' => 'Walnut'], 'cherry' => ['label' => 'Cherry'], 'painted' => ['label' => 'Painted'],
        ] + $unsure],
    ]],
];
