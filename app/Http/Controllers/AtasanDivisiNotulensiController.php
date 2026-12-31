<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\MeetingNote;
use App\Models\MeetingFollowUp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AtasanDivisiNotulensiController extends Controller
{
    /**
     * Display list of meeting notes.
     */
    public function meetingNotes(Request $request): View
    {
        $user = Auth::user();

        // Get all active divisions for the filter tabs
        $divisions = Division::where('is_active', true)->orderBy('code')->get();

        // Get selected division filter
        $selectedDivision = $request->get('division', 'all');

        // Query meeting notes from user's division only
        $query = MeetingNote::where('division_id', $user->division_id)
            ->with(['division', 'creator', 'followUps']);

        // Filter by division code if not 'all'
        if ($selectedDivision !== 'all') {
            $divisionModel = Division::where('code', $selectedDivision)->first();
            if ($divisionModel) {
                $query->where('division_id', $divisionModel->id);
            }
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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
            ->paginate(10)
            ->withQueryString();

        return view('atasan-divisi.meeting-notes', compact('meetingNotes', 'divisions', 'selectedDivision'));
    }

    /**
     * Display meeting note detail.
     */
    public function meetingNoteDetail(MeetingNote $meetingNote): View
    {
        $user = Auth::user();
        
        // Check if meeting note belongs to user's division
        if ($meetingNote->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        $meetingNote->load(['division', 'creator', 'followUps.assignedTo', 'followUps.assigner']);

        // Get users in same division for assignment dropdown
        $divisionUsers = User::where('division_id', $user->division_id)
            ->where('role_id', 1) // Admin Divisi
            ->where('is_active', true)
            ->get();

        return view('atasan-divisi.meeting-note-detail', compact('meetingNote', 'divisionUsers'));
    }

    /**
     * Store follow-up task for meeting note.
     */
    public function storeFollowUp(Request $request, MeetingNote $meetingNote): RedirectResponse
    {
        $user = Auth::user();
        
        // Check if meeting note belongs to user's division
        if ($meetingNote->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'task' => 'required|string|max:500',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500',
        ]);

        MeetingFollowUp::create([
            'meeting_note_id' => $meetingNote->id,
            'assigned_to' => $validated['assigned_to'],
            'assigned_by' => $user->id,
            'task' => $validated['task'],
            'due_date' => $validated['due_date'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->back()
            ->with('success', 'Tindak lanjut berhasil ditambahkan!');
    }

    /**
     * Display follow-ups list.
     */
    public function followUps(Request $request): View
    {
        $user = Auth::user();
        
        // Get status filter
        $status = $request->get('status', 'all');
        
        // Query follow-ups from user's division
        $query = MeetingFollowUp::whereHas('meetingNote', function($q) use ($user) {
                $q->where('division_id', $user->division_id);
            })
            ->with(['meetingNote', 'assignedTo', 'assigner']);

        // Filter by status
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('task', 'like', "%{$search}%");
        }

        $followUps = $query->orderBy('due_date', 'asc')
            ->paginate(10);

        // Count for tabs
        $pendingCount = MeetingFollowUp::whereHas('meetingNote', function($q) use ($user) {
                $q->where('division_id', $user->division_id);
            })
            ->where('status', 'pending')
            ->count();
        
        $inProgressCount = MeetingFollowUp::whereHas('meetingNote', function($q) use ($user) {
                $q->where('division_id', $user->division_id);
            })
            ->where('status', 'in_progress')
            ->count();
        
        $completedCount = MeetingFollowUp::whereHas('meetingNote', function($q) use ($user) {
                $q->where('division_id', $user->division_id);
            })
            ->where('status', 'completed')
            ->count();

        return view('atasan-divisi.follow-ups', compact(
            'followUps',
            'status',
            'pendingCount',
            'inProgressCount',
            'completedCount'
        ));
    }
}
