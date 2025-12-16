<?php

return [
    'light_to_medium' => [
        'count' => 3,
        'days' => 30,
    ],
    'medium_to_sp1' => [
        'count' => 2,
        'days' => 90,
    ],
    // if a SP of same type exists within 'suppress_duplicate_days' we skip auto-creating another
    'suppress_duplicate_days' => 60,
];
