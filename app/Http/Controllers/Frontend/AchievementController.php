<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::with(['industry', 'service'])
            ->where('is_published', true)
            ->orderBy('order')
            ->latest()
            ->get();

        // Grouping for specific sections in the design
        $auditProjects = $achievements->where('type', 'audit')->take(3); // Showcase 3
        $maProjects = $achievements->whereIn('type', ['mergers', 'feasibility']);
        $taxSettlements = $achievements->where('type', 'tax')->take(3);
        $legalCases = $achievements->where('type', 'legal');

        return view('achievements', compact('achievements', 'auditProjects', 'maProjects', 'taxSettlements', 'legalCases'));
    }
}
