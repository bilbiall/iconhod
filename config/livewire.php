<?php

/*
 * Only the settings that differ from Livewire's defaults (the rest come from the package config).
 */
return [

    'payload' => [
        'max_size' => 1024 * 1024,   // 1MB - maximum request payload size in bytes
        // Newsletter text blocks store rich-text as nested JSON inside builder blocks
        // (data.content.{block}.data.content.content.N.content.N...), so lists go past the default of 10.
        'max_nesting_depth' => 20,
        'max_calls' => 50,
        'max_components' => 200,
    ],

];
