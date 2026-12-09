<?php

/*
 | Guided questions for the project planner, keyed by service slug.
 | Every question is optional and always offers "Not sure". Option keys are what is stored;
 | labels are what the customer sees. `icon` names an SVG in resources/views/planner/icons.
 | `measure` describes what to measure:
 |   mode     room  -> length × width × ceiling height (a space)
 |            piece -> width × height × depth (something built)
 |            none  -> no measuring section
 |   item     label for one measured thing ("Kitchen", "Hood area", "Side")
 |   multiple true shows "Add another"; add_label is its button text; max caps the count (default 6)
 |   fields   optional per-field label overrides, keyed length|width|height|depth
 */
$unsure = ['unsure' => ['label' => 'Not sure yet', 'icon' => 'unsure']];
$finish = ['key' => 'finish', 'label' => 'Finish', 'options' => [
    'painted' => ['label' => 'Painted', 'icon' => 'finish-painted'],
    'stained' => ['label' => 'Stained wood', 'icon' => 'finish-stained'],
    'mixed' => ['label' => 'Painted with wood accents', 'icon' => 'finish-mixed'],
] + $unsure];

return [
    'range-hood-surrounds' => ['measure' => ['mode' => 'piece', 'item' => 'Hood area', 'fields' => ['width' => 'Width between cabinets', 'height' => 'Countertop to ceiling', 'depth' => false]], 'questions' => [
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
    'cabinet-transformations' => ['measure' => ['mode' => 'room', 'item' => 'Kitchen'], 'questions' => [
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
    'built-ins' => ['measure' => ['mode' => 'piece', 'item' => 'Built-in', 'multiple' => true, 'add_label' => 'Add another built-in', 'fields' => ['width' => 'Wall space wide', 'height' => 'Height available']], 'questions' => [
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
    'coffee-bars' => ['measure' => ['mode' => 'piece', 'item' => 'Coffee bar', 'fields' => ['width' => 'Wall space wide', 'height' => 'Floor to ceiling']], 'questions' => [
        ['key' => 'uppers', 'label' => 'Above the counter', 'options' => [
            'shelves' => ['label' => 'Open shelves'], 'cabinets' => ['label' => 'Wall cabinets'], 'none' => ['label' => 'Nothing'],
        ] + $unsure],
        $finish,
    ]],
    'fireplace-built-ins' => ['measure' => ['mode' => 'piece', 'item' => 'Side', 'multiple' => true, 'max' => 2, 'add_label' => 'Add the other side', 'fields' => ['width' => 'Wall space beside fireplace', 'height' => 'Floor to ceiling', 'depth' => 'Depth you would like (if known)']], 'questions' => [
        ['key' => 'sides', 'label' => 'Which sides of the fireplace?', 'options' => ['both' => ['label' => 'Both sides'], 'one' => ['label' => 'One side']] + $unsure],
        ['key' => 'layout', 'label' => 'Layout', 'options' => [
            'shelves_over_cabinets' => ['label' => 'Shelves over cabinets', 'icon' => 'bookcase'],
            'all_shelves' => ['label' => 'Shelves only'], 'all_cabinets' => ['label' => 'Cabinets only'],
        ] + $unsure],
        ['key' => 'mantel', 'label' => 'New mantel or surround trim?', 'options' => ['yes' => ['label' => 'Yes'], 'no' => ['label' => 'No']] + $unsure],
        $finish,
    ]],
    'office-cabinetry' => ['measure' => ['mode' => 'piece', 'item' => 'Wall', 'multiple' => true, 'add_label' => 'Add another wall', 'fields' => ['width' => 'Wall width', 'height' => 'Floor to ceiling', 'depth' => false]], 'questions' => [
        ['key' => 'workspaces', 'label' => 'Desk spaces', 'options' => ['1' => ['label' => 'One person'], '2' => ['label' => 'Two people']] + $unsure],
        ['key' => 'storage', 'label' => 'Storage needed', 'options' => ['files' => ['label' => 'File drawers'], 'shelves' => ['label' => 'Shelves'], 'both' => ['label' => 'Both']] + $unsure],
        $finish,
    ]],
    'architectural-trim' => ['measure' => ['mode' => 'room', 'item' => 'Room', 'multiple' => true, 'add_label' => 'Add another room'], 'questions' => [
        ['key' => 'trim_type', 'label' => 'What kind of trim work? (choose any)', 'multiple' => true, 'options' => [
            'paneling' => ['label' => 'Wainscoting / beadboard', 'icon' => 'paneling'], 'stairs' => ['label' => 'Stair treads', 'icon' => 'stairs'],
            'casing' => ['label' => 'Door / window casing'], 'crown' => ['label' => 'Crown moulding'], 'coffered' => ['label' => 'Coffered ceiling'],
        ]],
        ['key' => 'rooms', 'label' => 'How many rooms or areas?', 'options' => ['1' => ['label' => 'One'], '2_3' => ['label' => '2–3'], '4_plus' => ['label' => '4 or more']] + $unsure],
    ]],
    'custom-furniture' => ['measure' => ['mode' => 'piece', 'item' => 'Piece', 'fields' => ['width' => 'Length or width', 'height' => 'Height', 'depth' => 'Depth']], 'questions' => [
        ['key' => 'piece', 'label' => 'What piece?', 'options' => [
            'table' => ['label' => 'Table'], 'console' => ['label' => 'Console'], 'bed' => ['label' => 'Bed / headboard'], 'case' => ['label' => 'Dresser / cabinet'], 'other' => ['label' => 'Something else'],
        ]],
        ['key' => 'wood', 'label' => 'Wood', 'options' => [
            'oak' => ['label' => 'Oak'], 'walnut' => ['label' => 'Walnut'], 'cherry' => ['label' => 'Cherry'], 'painted' => ['label' => 'Painted'],
        ] + $unsure],
    ]],
];
