<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\Request;

class IndustryController extends Controller
{
    public function index()
    {
        $industries = Industry::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('industries', compact('industries'));
    }
}
