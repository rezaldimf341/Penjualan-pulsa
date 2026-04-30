<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // ← GANTI: pakai User, bukan Member
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        // Query user yang bukan admin
        $query = User::where('role', '!=', 'admin')
                     ->orWhereNull('role');
        
        // Filter by status
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        $members = $query->latest()->paginate(20)->withQueryString();
        
        return view('admin.members.index', [
            'members' => $members,
            'pendingCount' => User::where('status', 'pending')->where('role', '!=', 'admin')->count(),
            'approvedCount' => User::where('status', 'approved')->where('role', '!=', 'admin')->count(),
            'totalCount' => User::where('role', '!=', 'admin')->count(),
        ]);
    }

    public function approve(User $user) // ← Parameter: User, bukan Member
    {
        $user->update(['status' => 'approved', 'approved_at' => now()]);
        return back()->with('success', "✅ Akun {$user->name} telah disetujui!");
    }

    public function reject(User $user) // ← Parameter: User, bukan Member
    {
        $user->update(['status' => 'rejected']);
        return back()->with('info', "❌ Akun {$user->name} ditolak.");
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate(['ids.*' => 'required|exists:users,id']); // ← users, bukan members
        $ids = $validated['ids'];
        
        User::whereIn('id', $ids)->update([
            'status' => 'approved', 
            'approved_at' => now()
        ]);
        
        return back()->with('success', "✅ " . count($ids) . " akun disetujui!");
    }

    public function bulkReject(Request $request)
    {
        $validated = $request->validate(['ids.*' => 'required|exists:users,id']); // ← users, bukan members
        $ids = $validated['ids'];
        
        User::whereIn('id', $ids)->update(['status' => 'rejected']);
        
        return back()->with('info', "❌ " . count($ids) . " akun ditolak.");
    }

    public function detail(User $user) // ← Parameter: User, bukan Member
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '-', // ← phone mungkin null
            'status' => $user->status,
            'notes' => $user->notes ?? '', // ← notes mungkin null
            'created_at' => $user->created_at->format('d M Y H:i'),
            'id_document' => $user->id_document ? Storage::url($user->id_document) : null,
        ]);
    }
}