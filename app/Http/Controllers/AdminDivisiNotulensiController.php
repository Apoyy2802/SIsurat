<?php

namespace App\Http\Controllers;

use App\Models\MeetingNote;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDivisiNotulensiController extends Controller
{
    /**
     * Show create meeting note form.
     *
     * @return View
     */
    public function createMeetingNote(): View
    {
        $user = Auth::user();
        
        return view('admin-divisi.create-meeting-note');
    }

    /**
     * Store new meeting note.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function storeMeetingNote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'attendees' => 'required|string',
            'agenda' => 'required|string',
        ]);

        $user = Auth::user();

        // Generate meeting number
        $year = date('Y');
        $month = date('m');
        $lastNumber = MeetingNote::where('division_id', $user->division_id)
            ->whereYear('meeting_date', $year)
            ->whereMonth('meeting_date', $month)
            ->count() + 1;
        
        $meetingNumber = sprintf('NOT/%s/%s/%03d/%s', 
            $user->division->code, 
            $month, 
            $lastNumber, 
            $year
        );

        // Create meeting note
        $meetingNote = MeetingNote::create([
            'division_id' => $user->division_id,
            'created_by' => $user->id,
            'meeting_number' => $meetingNumber,
            'title' => $validated['title'],
            'meeting_date' => $validated['meeting_date'],
            'attendees' => $validated['attendees'],
            'agenda' => $validated['agenda'],
        ]);

        return redirect()->route('admin-divisi.dashboard')
            ->with('success', 'Notulensi berhasil disimpan!');
    }

    /**
     * Display list of meeting notes.
     *
     * @param Request $request
     * @return View
     */
    public function meetingNotes(Request $request): View
    {
        $user = Auth::user();
        
        // Query meeting notes for user's division
        $query = MeetingNote::where('division_id', $user->division_id)
            ->with(['creator', 'division']);

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('meeting_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->where('meeting_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->where('meeting_date', '<=', $request->date_to);
        }

        $meetingNotes = $query->orderBy('meeting_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin-divisi.meeting-notes', compact('meetingNotes'));
    }

    /**
     * Show meeting note detail.
     *
     * @param MeetingNote $meetingNote
     * @return View
     */
    public function showMeetingNote(MeetingNote $meetingNote): View
    {
        $user = Auth::user();
        
        // Check if user can access this meeting note
        if ($meetingNote->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        $meetingNote->load(['creator', 'division', 'followUps']);

        return view('admin-divisi.show-meeting-note', compact('meetingNote'));
    }
}
