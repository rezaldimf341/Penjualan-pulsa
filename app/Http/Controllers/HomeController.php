<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\SocialLink;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::where('is_active', true)->get();
        $socialLinks = SocialLink::where('is_active', true)->get();
        $waNumber = SocialLink::where('platform', 'WhatsApp')->where('is_active', true)->first();
        
        return view('home', compact('portfolios', 'socialLinks', 'waNumber'));
    }
}