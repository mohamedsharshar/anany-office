<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Industry;
use App\Models\InvestmentOpportunity;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->take(6)->get();
        // Fallback to all if featured not set? For now just take 6.

        $sectors = Industry::where('is_active', true)->take(8)->get();

        $opportunities = InvestmentOpportunity::where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('services', 'sectors', 'opportunities'));
    }
}
