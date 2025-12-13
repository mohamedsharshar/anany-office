<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IsoTrainingController extends Controller
{
    private $categories = [
        'quality' => [
            'icon' => 'award',
            'standards' => ['ISO 9001', 'ISO 10002', 'ISO 10004', 'ISO 21001']
        ],
        'environment' => [
            'icon' => 'leaf',
            'standards' => ['ISO 14001', 'ISO 14064', 'ISO 50001', 'ISO 46001', 'ISO 37101']
        ],
        'health_safety' => [
            'icon' => 'shield-check',
            'standards' => ['ISO 45001', 'ISO 22301', 'ISO 39001']
        ],
        'food_agriculture' => [
            'icon' => 'sprout',
            'standards' => ['ISO 22000', 'ISO 22005', 'ISO 34101']
        ],
        'cybersecurity' => [
            'icon' => 'lock',
            'standards' => ['ISO 27001', 'ISO 27017', 'ISO 27018', 'ISO 27701', 'ISO 27032']
        ],
        'innovation' => [
            'icon' => 'lightbulb',
            'standards' => ['ISO 56002', 'ISO 30401', 'ISO 38500']
        ],
        'ai' => [
            'icon' => 'cpu',
            'standards' => ['ISO/IEC 42001', 'ISO/IEC 23894', 'ISO/IEC TR 24028', 'ISO/IEC 22989']
        ],
        'space' => [
            'icon' => 'rocket',
            'standards' => ['ISO 14620', 'ISO 16158', 'ISO 24113', 'ISO 26870', 'ISO 28340']
        ],
    ];

    public function index()
    {
        return view('frontend.services.iso', ['categories' => $this->categories]);
    }

    public function show($category)
    {
        if (!array_key_exists($category, $this->categories)) {
            abort(404);
        }

        $data = $this->categories[$category];
        $slug = $category;

        return view('frontend.services.iso_category', compact('data', 'slug'));
    }
}
