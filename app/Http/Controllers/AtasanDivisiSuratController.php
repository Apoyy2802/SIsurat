<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterApproval;
use App\Models\StoredFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AtasanDivisiSuratController extends Controller
{
    /**
     * Display list of letter approvals.
     */
    public function approvals(Request $request): View
    {
        $user = Auth::user();
        
        // Get status filter (default: pending)
        $status = $request->get('status', 'pending');
        
        // Query letters from user's division
        $query = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->with(['letterCode', 'creator', 'division', 'approvals.approver']);

        // Filter by status
        if ($status === 'pending') {
            $query->where('status', 'pending');
        } elseif ($status === 'approved') {
            $query->where('status', 'approved');
        } elseif ($status === 'rejected') {
            $query->where('status', 'rejected');
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $letters = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        // Count for tabs
        $pendingCount = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'pending')
            ->count();
        
        $approvedCount = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'approved')
            ->count();
        
        $rejectedCount = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'rejected')
            ->count();

        return view('atasan-divisi.approvals', compact(
            'letters',
            'status',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Display letter detail for approval.
     */
    public function approvalDetail(Letter $letter): View
    {
        $user = Auth::user();
        
        // Check if letter belongs to user's division
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        $letter->load(['letterCode', 'creator', 'division', 'approvals.approver']);

        return view('atasan-divisi.approval-detail', compact('letter'));
    }

    /**
     * Approve letter and generate QR code.
     */
    public function approveLetter(Request $request, Letter $letter): RedirectResponse
    {
        $user = Auth::user();
        
        // Check if letter belongs to user's division
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Check if letter is in pending status
        if ($letter->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Surat ini sudah diproses sebelumnya!');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        // Update letter status
        $letter->update([
            'status' => 'approved',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create approval record
        LetterApproval::create([
            'letter_id' => $letter->id,
            'approver_id' => $user->id,
            'status' => 'approved',
            'notes' => $validated['notes'] ?? null,
            'approved_at' => now(),
        ]);

        // Generate QR Code
        $this->generateQRCode($letter);

        return redirect()->route('atasan-divisi.pengajuan')
            ->with('success', 'Surat berhasil disetujui dan QR Code telah dibuat!');
    }

    /**
     * Reject letter.
     */
    public function rejectLetter(Request $request, Letter $letter): RedirectResponse
    {
        $user = Auth::user();
        
        // Check if letter belongs to user's division
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Check if letter is in pending status
        if ($letter->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Surat ini sudah diproses sebelumnya!');
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        // Update letter status
        $letter->update([
            'status' => 'rejected',
            'notes' => $validated['notes'],
        ]);

        // Create approval record
        LetterApproval::create([
            'letter_id' => $letter->id,
            'approver_id' => $user->id,
            'status' => 'rejected',
            'notes' => $validated['notes'],
            'approved_at' => now(),
        ]);

        return redirect()->route('atasan-divisi.pengajuan')
            ->with('success', 'Surat telah ditolak!');
    }

    /**
     * Generate QR Code for approved letter.
     */
    private function generateQRCode(Letter $letter): void
    {
        StoredFile::generateAndStoreLetterQr($letter);
    }

    /**
     * Display archived letters for the division.
     *
     * @param Request $request
     * @return View
     */
    public function archives(Request $request): View
    {
        $user = Auth::user();

        $query = Letter::where('division_id', $user->division_id)
            ->where('status', 'archived')
            ->with(['letterCode', 'creator', 'division']);

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($request->has('date_from') && $request->date_from != '') {
            $query->where('letter_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->where('letter_date', '<=', $request->date_to);
        }

        $archives = $query->orderBy('letter_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('atasan-divisi.archives', compact('archives'));
    }

    /**
     * Preview PDF attachment of a letter.
     *
     * @param Letter $letter
     * @return Response
     */
    public function previewPDF(Letter $letter): Response
    {
        $user = Auth::user();
        
        // Check if letter belongs to user's division
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Check if letter has attachment
        if (!$letter->attachment) {
            abort(404, 'Lampiran tidak ditemukan');
        }

        return StoredFile::inlineResponse($letter->attachment);
    }
}
