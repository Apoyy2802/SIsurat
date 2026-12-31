<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\MeetingNote;
use App\Models\MeetingFollowUp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AdminPusatNotulensiController extends Controller
{
    /**
     * Display list of meeting notes for Admin Pusat.
     */
    public function meetingNotes(Request $request): View
    {
        // Get all active divisions for filter tabs
        $divisions = Division::where('is_active', true)->orderBy('code')->get();

        // Get selected division filter
        $selectedDivision = $request->get('division', 'all');

        // Admin Pusat can view meeting notes from all divisions
        $query = MeetingNote::with(['division', 'creator', 'followUps']);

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

        return view('admin-pusat.meeting-notes', compact('meetingNotes', 'divisions', 'selectedDivision'));
    }

    /**
     * Display meeting note detail for Admin Pusat.
     */
    public function meetingNoteDetail(MeetingNote $meetingNote): View
    {
        $meetingNote->load(['division', 'creator', 'followUps.assignedTo', 'followUps.assigner']);

        // Get users in same division for assignment dropdown
        $divisionUsers = User::where('division_id', $meetingNote->division_id)
            ->where('role_id', 1) // Admin Divisi
            ->where('is_active', true)
            ->get();

        return view('admin-pusat.meeting-note-detail', compact('meetingNote', 'divisionUsers'));
    }

    /**
     * Store follow up for meeting note (Admin Pusat).
     */
    public function storeFollowUp(Request $request, MeetingNote $meetingNote): RedirectResponse
    {
        $user = Auth::user();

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

        return redirect()->route('admin-pusat.notulensi.detail', $meetingNote->id)
            ->with('success', 'Tindak lanjut berhasil ditambahkan!');
    }

    /**
     * Approve a meeting note (Admin Pusat).
     */
    public function approveMeetingNote(MeetingNote $meetingNote): RedirectResponse
    {
        $meetingNote->update([
            'status' => 'approved',
            'rejection_notes' => null,
        ]);

        return redirect()->route('admin-pusat.notulensi.detail', $meetingNote->id)
            ->with('success', 'Notulensi berhasil disetujui!');
    }

    /**
     * Reject a meeting note (Admin Pusat).
     */
    public function rejectMeetingNote(Request $request, MeetingNote $meetingNote): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_notes' => 'required|string|max:500',
        ]);

        $meetingNote->update([
            'status' => 'rejected',
            'rejection_notes' => $validated['rejection_notes'],
        ]);

        return redirect()->route('admin-pusat.notulensi.detail', $meetingNote->id)
            ->with('success', 'Notulensi telah ditolak.');
    }
}
