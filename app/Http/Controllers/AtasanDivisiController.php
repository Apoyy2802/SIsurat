<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\MeetingNote;
use App\Models\MeetingFollowUp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AtasanDivisiController extends Controller
{
    /**
     * Display dashboard for Atasan Divisi.
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        
        // Get pending letters waiting for approval from this division
        $pendingLetters = Letter::where('division_id', $user->division_id)
            ->where('status', 'pending')
            ->with(['letterCode', 'creator', 'division'])
            ->latest()
            ->take(5)
            ->get();

        // Count approved letters this month
        $totalApproved = Letter::where('division_id', $user->division_id)
            ->where('status', 'approved')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        // Count rejected letters this month
        $totalRejected = Letter::where('division_id', $user->division_id)
            ->where('status', 'rejected')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        // Get recent meeting notes from this division
        $recentMeetings = MeetingNote::where('division_id', $user->division_id)
            ->with(['division', 'creator'])
            ->latest('meeting_date')
            ->take(5)
            ->get();

        // Get follow-ups that need attention
        $meetingsNeedingFollowUp = MeetingFollowUp::whereHas('meetingNote', function($query) use ($user) {
                $query->where('division_id', $user->division_id);
            })
            ->where('status', 'pending')
            ->with(['meetingNote', 'assignedTo'])
            ->latest()
            ->take(5)
            ->get();

        return view('atasan-divisi.dashboard', compact(
            'pendingLetters',
            'totalApproved',
            'totalRejected',
            'recentMeetings',
            'meetingsNeedingFollowUp'
        ));
    }

    // Methods untuk surat dan notulensi sudah dipindahkan ke:
    // - AtasanDivisiSuratController
    // - AtasanDivisiNotulensiController

    /**
     * Update user password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password lama tidak sesuai!']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }
}