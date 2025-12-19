<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    public function audit()
    {
        $services = Service::active()->byCategory('audit')->ordered()->get();
        return view('services.audit', compact('services'));
    }

    public function tax()
    {
        $services = Service::active()->byCategory('tax')->ordered()->get();
        return view('services.tax', compact('services'));
    }

    public function corporate()
    {
        $services = Service::active()->byCategory('corporate')->ordered()->get();
        return view('services.corporate', compact('services'));
    }

    public function advisory()
    {
        $services = Service::active()->byCategory('advisory')->ordered()->get();
        return view('services.advisory', compact('services'));
    }

    public function legal()
    {
        $services = Service::active()->byCategory('legal')->ordered()->get();
        return view('services.legal', compact('services'));
    }

    public function advanced()
    {
        $services = Service::active()->byCategory('advanced')->ordered()->get();
        return view('services.advanced', compact('services'));
    }
}
