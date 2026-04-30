<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Price;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_members' => Member::count(),
            'pending_members' => Member::where('status', 'pending')->count(),
            'approved_members' => Member::where('status', 'approved')->count(),
            'total_prices' => Price::count(),
            'active_prices' => Price::where('status', 'active')->count(),
        ];
        
        $pendingMembers = Member::where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
            
        $recentPrices = Price::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'pendingMembers', 'recentPrices'));
    }
}