<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Price;
use App\Models\PriceCategory;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    // ✅ Homepage (public)
    public function index()
    {
        $prices = Cache::remember('prices.active.home', 300, function () {
            return Price::where('status', 'active')
                ->with('category')
                ->orderBy('category_id')
                ->orderBy('nominal')
                ->get()
                ->groupBy('category_slug')
                ->map->toArray()
                ->toArray();
        });
        
        $categories = Cache::remember('categories.active', 300, function () {
            return PriceCategory::whereHas('prices', fn($q) => $q->where('status', 'active'))
                ->orderBy('name')
                ->get()
                ->map->toArray()
                ->toArray();
        });
        
        $portfolios = Cache::remember('portfolios.active.home', 300, function () {
            return Portfolio::where('is_active', true)
                ->latest()
                ->take(6)
                ->get()
                ->map->toArray()
                ->toArray();
        });
        
        $testimonials = [
            ['name' => 'Andi Pratama', 'role' => 'Pelanggan sejak 2024', 'quote' => 'Prosesnya cepet banget!', 'avatar' => 'A'],
            ['name' => 'Siti Rahayu', 'role' => 'Reseller Pulsa', 'quote' => 'Harga paling murah!', 'avatar' => 'S'],
            ['name' => 'Budi Santoso', 'role' => 'Pelanggan VIP', 'quote' => 'Token PLN darurat jam 2 pagi!', 'avatar' => 'B'],
        ];
        
        return view('home', compact('prices', 'categories', 'portfolios', 'testimonials'));
    }
    
    // ✅ Member Dashboard (hanya approved)
    public function userDashboard()
    {
        $user = Auth::user();
        
        // Nanti ambil data real dari database
        $recentOrders = []; 
        $balance = 0;
        
        return view('member.dashboard', compact('user', 'recentOrders', 'balance'));
    }
    
    // ✅ Order Page (hanya approved)
    public function orderPage(Request $request)
    {
        $prices = Price::where('status', 'active')->get()->map->toArray();
        $categories = PriceCategory::all()->map->toArray();
        
        // Pre-fill item jika ada parameter dari homepage
        $selectedItem = $request->query('item');
        
        return view('member.order', compact('prices', 'categories', 'selectedItem'));
    }
    
    // ✅ History Page (hanya approved)
    public function historyPage()
    {
        // Nanti ambil dari database: Auth::user()->transactions()
        $transactions = [];
        return view('member.history', compact('transactions'));
    }
    
    // ✅ API Prices (hanya approved)
    public function apiPrices()
    {
        return response()->json([
            'success' => true,
            'data' => Price::where('status', 'active')
                ->with('category')
                ->get()
                ->map->toArray()
        ]);
    }
}