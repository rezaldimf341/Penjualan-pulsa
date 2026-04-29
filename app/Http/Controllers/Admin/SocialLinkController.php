<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index()
    {
        $socialLinks = SocialLink::all();
        return view('admin.social.index', compact('socialLinks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|unique:social_links',
            'url' => 'required|url',
            'icon' => 'nullable'
        ]);

        SocialLink::create($request->all());
        return redirect()->back()->with('success', 'Social link added');
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $request->validate([
            'url' => 'required|url',
            'icon' => 'nullable'
        ]);

        $socialLink->update($request->only(['url', 'icon', 'is_active']));
        return redirect()->back()->with('success', 'Social link updated');
    }

    public function destroy(SocialLink $socialLink)
    {
        $socialLink->delete();
        return redirect()->back()->with('success', 'Social link deleted');
    }
}