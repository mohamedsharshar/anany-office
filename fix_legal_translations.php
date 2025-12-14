<?php

use App\Models\Achievement;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$legalUpdates = [
    'Franchise Contracts' => [
        'key' => 'franchise_contracts',
        'desc' => 'franchise_desc'
    ],
    'JSC Incorporation' => [
        'key' => 'jsc_incorporation',
        'desc' => 'jsc_desc'
    ],
    'Commercial Arbitration' => [
        'key' => 'commercial_arbitration',
        'desc' => 'arbitration_desc'
    ],
    'FIDIC Contracts' => [
        'key' => 'fidic_contracts',
        'desc' => 'fidic_desc'
    ],
];

foreach ($legalUpdates as $englishTitle => $keys) {
    $achievement = Achievement::where('title_en', $englishTitle)->first();

    if ($achievement) {
        $achievement->update([
            'title_en' => __('achievements.' . $keys['key'], [], 'en'),
            'title_ar' => __('achievements.' . $keys['key'], [], 'ar'),
            'description_en' => __('achievements.' . $keys['desc'], [], 'en'),
            'description_ar' => __('achievements.' . $keys['desc'], [], 'ar'),
        ]);
        echo "Updated: $englishTitle\n";
    } else {
        echo "Not Found: $englishTitle\n";
    }
}
