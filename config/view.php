<?php

return [
    'paths' => [resource_path('views')],

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views')) ?: storage_path('framework/views')
    ),

    'cache' => true,
    'compiled_extension' => 'php',
    'check_cache_timestamps' => true,
    'relative_hash' => false,
];
