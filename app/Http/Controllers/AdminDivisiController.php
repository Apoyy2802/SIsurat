<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\MeetingNote;
use App\Models\MeetingFollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDivisiController extends Controller
{
    /**
     * Display dashboard for Admin Divisi.
     *
     * @return View
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        
        // Get real data for dashboard
        $totalDrafts = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'draft')
            ->count();
            
        $totalSubmitted = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'pending')
            ->count();
            
        $totalApproved = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'approved')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->count();
            
        $totalRejected = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'rejected')
            ->count();
        
        // Recent meetings
        $recentMeetings = MeetingNote::where('division_id', $user->division_id)
            ->orderBy('meeting_date', 'desc')
            ->limit(5)
            ->get();
        
        // Follow ups assigned to user
        $followUps = MeetingFollowUp::whereHas('meetingNote', function($query) use ($user) {
                $query->where('division_id', $user->division_id);
            })
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();
        
        // Recent letters (both incoming and outgoing)
        $recentLetters = Letter::where('division_id', $user->division_id)
            ->orderBy('letter_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin-divisi.dashboard', compact(
            'totalDrafts',
            'totalSubmitted',
            'totalApproved',
            'totalRejected',
            'recentMeetings',
            'followUps',
            'recentLetters'
        ));
    }

    // Methods untuk surat dan notulensi sudah dipindahkan ke:
    // - AdminDivisiSuratController
    // - AdminDivisiNotulensiController
}

