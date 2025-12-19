@extends('admin.layout')

@section('header')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.reports') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.reports_desc') }}</p>
        </div>
        <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
            <i data-lucide="printer" class="w-4 h-4"></i>
            {{ __('admin.print_report') }}
        </button>
    </div>
@endsection

@section('content')
@php
    use App\Models\ContactSubmission;
    use App\Models\QuoteRequest;
    use App\Models\InvestmentRequest;
    use App\Models\User;
    
    // Current month stats
    $thisMonthStart = now()->startOfMonth();
    $lastMonthStart = now()->subMonth()->startOfMonth();
    $lastMonthEnd = now()->subMonth()->endOfMonth();
    
    // Contact submissions
    $contactTotal = ContactSubmission::count();
    $contactThisMonth = ContactSubmission::where('created_at', '>=', $thisMonthStart)->count();
    $contactLastMonth = ContactSubmission::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
    $contactRead = ContactSubmission::where('is_read', true)->count();
    
    // Quote requests
    $quoteTotal = QuoteRequest::count();
    $quoteThisMonth = QuoteRequest::where('created_at', '>=', $thisMonthStart)->count();
    $quoteLastMonth = QuoteRequest::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
    $quoteRead = QuoteRequest::where('is_read', true)->count();
    
    // Investment requests
    $investmentTotal = InvestmentRequest::count();
    $investmentThisMonth = InvestmentRequest::where('created_at', '>=', $thisMonthStart)->count();
    $investmentLastMonth = InvestmentRequest::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
    $investmentRead = InvestmentRequest::where('is_read', true)->count();
    
    // Totals
    $totalRequests = $contactTotal + $quoteTotal + $investmentTotal;
    $totalThisMonth = $contactThisMonth + $quoteThisMonth + $investmentThisMonth;
    $totalLastMonth = $contactLastMonth + $quoteLastMonth + $investmentLastMonth;
    $totalRead = $contactRead + $quoteRead + $investmentRead;
    $responseRate = $totalRequests > 0 ? round(($totalRead / $totalRequests) * 100) : 0;
    
    // Growth calculation
    $growth = $totalLastMonth > 0 ? round((($totalThisMonth - $totalLastMonth) / $totalLastMonth) * 100) : ($totalThisMonth > 0 ? 100 : 0);
    
    // Users stats
    $totalUsers = User::count();
    $newUsersThisMonth = User::where('created_at', '>=', $thisMonthStart)->count();
    
    // Popular services (from quote requests)
    $popularServices = QuoteRequest::select('service_type', \DB::raw('count(*) as count'))
        ->whereNotNull('service_type')
        ->where('service_type', '!=', '')
        ->groupBy('service_type')
        ->orderByDesc('count')
        ->limit(5)
        ->get();
    
    // Monthly data for chart (last 6 months)
    $monthlyData = [];
    $maxMonthTotal = 1;
    for ($i = 5; $i >= 0; $i--) {
        $month = now()->subMonths($i);
        $monthStart = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();
        
        $contact = ContactSubmission::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $quote = QuoteRequest::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $investment = InvestmentRequest::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $total = $contact + $quote + $investment;
        
        if ($total > $maxMonthTotal) $maxMonthTotal = $total;
        
        $monthlyData[] = [
            'month' => $month->locale(app()->getLocale())->isoFormat('MMM'),
            'contact' => $contact,
            'quote' => $quote,
            'investment' => $investment,
            'total' => $total,
        ];
    }
    
    // Recent requests
    $recentRequests = collect()
        ->merge(ContactSubmission::latest()->limit(3)->get()->map(fn($r) => ['type' => 'contact', 'name' => $r->name, 'email' => $r->email, 'date' => $r->created_at, 'is_read' => $r->is_read]))
        ->merge(QuoteRequest::latest()->limit(3)->get()->map(fn($r) => ['type' => 'quote', 'name' => $r->name, 'email' => $r->email, 'date' => $r->created_at, 'is_read' => $r->is_read]))
        ->merge(InvestmentRequest::latest()->limit(3)->get()->map(fn($r) => ['type' => 'investment', 'name' => $r->name, 'email' => $r->email, 'date' => $r->created_at, 'is_read' => $r->is_read]))
        ->sortByDesc('date')
        ->take(5);
@endphp

<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Requests -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">{{ __('admin.total_requests') }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalRequests }}</p>
                    @if($growth != 0)
                    <p class="text-xs mt-1 {{ $growth >= 0 ? 'text-green-600' : 'text-red-600' }} flex items-center gap-1">
                        <i data-lucide="{{ $growth >= 0 ? 'trending-up' : 'trending-down' }}" class="w-3 h-3"></i>
                        {{ $growth >= 0 ? '+' : '' }}{{ $growth }}%
                    </p>
                    @endif
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i data-lucide="inbox" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- This Month -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">{{ __('admin.this_month') }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalThisMonth }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ now()->locale(app()->getLocale())->isoFormat('MMMM') }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i data-lucide="calendar" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Response Rate -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">{{ __('admin.response_rate') }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $responseRate }}%</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $totalRead }}/{{ $totalRequests }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i data-lucide="check-circle" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">{{ __('admin.total_users') }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalUsers }}</p>
                    <p class="text-xs text-gray-400 mt-1">+{{ $newUsersThisMonth }} {{ __('admin.new') }}</p>
                </div>
                <div class="bg-amber-100 p-3 rounded-full">
                    <i data-lucide="users" class="w-6 h-6 text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monthly Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                <i data-lucide="bar-chart-3" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-blue-600"></i>
                {{ __('admin.monthly_stats') }}
            </h3>
            <div class="h-52">
                <div class="flex items-end justify-between h-full gap-3 px-2">
                    @foreach($monthlyData as $data)
                    @php
                        $heightPercent = $maxMonthTotal > 0 ? ($data['total'] / $maxMonthTotal) * 100 : 0;
                        $minHeight = $data['total'] > 0 ? 15 : 5;
                        $height = max($heightPercent, $minHeight);
                    @endphp
                    <div class="flex flex-col items-center flex-1 h-full justify-end">
                        <div class="text-xs font-bold text-gray-700 mb-2">{{ $data['total'] }}</div>
                        <div class="w-full max-w-[50px] rounded-t-lg bg-gradient-to-t from-blue-600 to-blue-400 hover:from-blue-700 hover:to-blue-500 transition-all cursor-pointer relative group" 
                             style="height: {{ $height }}%">
                            <!-- Tooltip -->
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block z-10">
                                <div class="bg-gray-800 text-white text-xs rounded-lg py-2 px-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                                        {{ __('admin.contact') }}: {{ $data['contact'] }}
                                    </div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                                        {{ __('admin.quote') }}: {{ $data['quote'] }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                        {{ __('admin.investment') }}: {{ $data['investment'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 mt-3 font-medium">{{ $data['month'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Requests by Type -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                <i data-lucide="pie-chart" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-purple-600"></i>
                {{ __('admin.requests_by_type') }}
            </h3>
            <div class="space-y-5">
                <!-- Contact -->
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                            {{ __('admin.contact_requests') }}
                        </span>
                        <span class="font-bold text-gray-800">{{ $contactTotal }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-purple-500 h-2.5 rounded-full transition-all" style="width: {{ $totalRequests > 0 ? ($contactTotal / $totalRequests) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <!-- Quote -->
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>
                            {{ __('admin.quote_requests_report') }}
                        </span>
                        <span class="font-bold text-gray-800">{{ $quoteTotal }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-green-500 h-2.5 rounded-full transition-all" style="width: {{ $totalRequests > 0 ? ($quoteTotal / $totalRequests) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <!-- Investment -->
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            {{ __('admin.investment_requests_report') }}
                        </span>
                        <span class="font-bold text-gray-800">{{ $investmentTotal }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-amber-500 h-2.5 rounded-full transition-all" style="width: {{ $totalRequests > 0 ? ($investmentTotal / $totalRequests) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Popular Services -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="star" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-amber-500"></i>
                {{ __('admin.popular_services') }}
            </h3>
            @if($popularServices->count() > 0)
            <div class="space-y-3">
                @foreach($popularServices as $index => $service)
                <div class="flex items-center justify-between p-3 {{ $index === 0 ? 'bg-amber-50 border border-amber-100' : 'bg-gray-50' }} rounded-lg">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 flex items-center justify-center rounded-full {{ $index === 0 ? 'bg-amber-500 text-white' : 'bg-gray-300 text-gray-600' }} font-bold text-sm">
                            {{ $index + 1 }}
                        </span>
                        <span class="text-gray-700 font-medium">{{ $service->service_type }}</span>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold">
                        {{ $service->count }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-10 text-gray-400">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 stroke-1"></i>
                <p>{{ __('admin.no_requests_yet') }}</p>
            </div>
            @endif
        </div>

        <!-- Recent Requests -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="clock" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-blue-600"></i>
                {{ __('admin.recent_requests') }}
            </h3>
            @if($recentRequests->count() > 0)
            <div class="space-y-3">
                @foreach($recentRequests as $request)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0
                        {{ $request['type'] === 'contact' ? 'bg-purple-100 text-purple-600' : '' }}
                        {{ $request['type'] === 'quote' ? 'bg-green-100 text-green-600' : '' }}
                        {{ $request['type'] === 'investment' ? 'bg-amber-100 text-amber-600' : '' }}">
                        {{ mb_substr($request['name'], 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-800 truncate">{{ $request['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $request['date']->locale(app()->getLocale())->diffForHumans() }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full font-medium flex-shrink-0
                        {{ $request['type'] === 'contact' ? 'bg-purple-100 text-purple-700' : '' }}
                        {{ $request['type'] === 'quote' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $request['type'] === 'investment' ? 'bg-amber-100 text-amber-700' : '' }}">
                        {{ __('admin.' . $request['type']) }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-10 text-gray-400">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 stroke-1"></i>
                <p>{{ __('admin.no_requests_yet') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        nav, aside, button, .no-print { display: none !important; }
        .lg\:mr-64, .lg\:ml-64 { margin: 0 !important; }
        body { background: white !important; }
    }
</style>
@endpush
@endsection
