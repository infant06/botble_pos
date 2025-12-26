<?php

return [
    [
        'name' => 'POS System',
        'flag' => 'pos.index',
    ],
    [
        'name' => 'Create Orders',
        'flag' => 'pos.create',
        'parent_flag' => 'pos.index',
    ],
];
