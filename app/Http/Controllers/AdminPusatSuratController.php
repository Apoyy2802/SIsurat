<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterApproval;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminPusatSuratController extends Controller
{
    /**
     * Display list of letter approvals from all divisions.
     */
    public function approvals(Request $request): View
    {
        // Get status filter (default: pending)
        $status = $request->get('status', 'pending');
        
        // Get division filter
        $divisionId = $request->get('division');
        
        // Query all outgoing letters
        $query = Letter::where('type', 'outgoing')
            ->with(['letterCode', 'creator', 'division', 'approvals.approver']);

        // Filter by division if selected
        if ($divisionId) {
            $query->where('division_id', $divisionId);
        }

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

        // Get all divisions for filter dropdown
        $divisions = Division::where('is_active', true)->get();

        // Count for tabs
        $pendingCount = Letter::where('type', 'outgoing')
            ->where('status', 'pending')
            ->count();
        
        $approvedCount = Letter::where('type', 'outgoing')
            ->where('status', 'approved')
            ->count();
        
        $rejectedCount = Letter::where('type', 'outgoing')
            ->where('status', 'rejected')
            ->count();

        return view('admin-pusat.approvals', compact(
            'letters',
            'status',
            'divisions',
            'divisionId',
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
        $letter->load(['letterCode', 'creator', 'division', 'approvals.approver']);

        return view('admin-pusat.approval-detail', compact('letter'));
    }

    /**
     * Approve letter and generate QR code.
     */
    public function approveLetter(Request $request, Letter $letter): RedirectResponse
    {
        $user = Auth::user();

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

        return redirect()->route('admin-pusat.pengajuan')
            ->with('success', 'Surat berhasil disetujui dan QR Code telah dibuat!');
    }

    /**
     * Reject letter.
     */
    public function rejectLetter(Request $request, Letter $letter): RedirectResponse
    {
        $user = Auth::user();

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

        return redirect()->route('admin-pusat.pengajuan')
            ->with('success', 'Surat telah ditolak!');
    }

    /**
     * Generate QR Code for approved letter.
     */
    private function generateQRCode(Letter $letter): void
    {
        // Create QR code content with letter details
        $qrContent = route('letter.verify', ['letter' => $letter->id]) . "\n";
        $qrContent .= "Nomor: {$letter->letter_number}\n";
        $qrContent .= "Divisi: {$letter->division->name}\n";
        $qrContent .= "Tanggal: {$letter->letter_date->format('d/m/Y')}";

        // Generate QR code as SVG (no imagick needed) and save to storage
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->generate($qrContent);

        // Save QR code to storage
        $filename = 'qrcodes/' . str_replace('/', '_', $letter->letter_number) . '.svg';
        Storage::disk('public')->put($filename, $qrCode);

        // Update letter with QR code path
        $letter->update([
            'qr_code' => $filename,
        ]);
    }

    /**
     * Preview PDF surat (dari data letter yang tersimpan) untuk Admin Pusat.
     * Semua status bisa dipreview.
     */
    public function printLetter(Letter $letter): Response
    {
        $signerCount = 0;
        if ($letter->signature_type === 'manual') {
            if (!empty($letter->signer_1_name)) $signerCount++;
            if (!empty($letter->signer_2_name)) $signerCount++;
            if (!empty($letter->signer_3_name)) $signerCount++;
        }

        $verifyUrl = route('letter.verify', $letter->id);

        $data = [
            'letter_number'     => $letter->letter_number,
            'letter_code'       => $letter->letterCode->name,
            'subject'           => $letter->subject,
            'recipient'         => $letter->recipient ?? '-',
            'letter_date'       => \Carbon\Carbon::parse($letter->letter_date)->locale('id')->isoFormat('D MMMM YYYY'),
            'content'           => $letter->content,
            'division'          => $letter->division->name,
            'division_code'     => $letter->division->code ?? '',
            'created_by'        => $letter->creator->name,
            'is_preview'        => $letter->status !== 'approved',
            'signature_type'    => $letter->signature_type ?? 'manual',
            'signer_count'      => $signerCount,
            'signer_1_name'     => $letter->signer_1_name,
            'signer_1_position' => $letter->signer_1_position,
            'signer_2_name'     => $letter->signer_2_name,
            'signer_2_position' => $letter->signer_2_position,
            'signer_3_name'     => $letter->signer_3_name,
            'signer_3_position' => $letter->signer_3_position,
            'verify_url'        => $verifyUrl,
            'qr_code_path'      => $letter->qr_code,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.letter-print', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'surat-' . str_replace('/', '-', $letter->letter_number) . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Display all letters from all divisions (Semua Surat).
     */
    public function allLetters(Request $request): View
    {
        $query = Letter::query()->with(['letterCode', 'division', 'creator']);

        // Search by letter number or subject
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Filter by division
        if ($request->filled('division')) {
            $query->where('division_id', $request->get('division'));
        }

        // Filter by type: incoming (masuk) / outgoing (keluar)
        if ($request->filled('type') && in_array($request->get('type'), ['incoming', 'outgoing'], true)) {
            $query->where('type', $request->get('type'));
        }

        // Filter by status (draft / pending / approved / rejected / archived)
        if ($request->filled('status') && in_array($request->get('status'), ['draft', 'pending', 'approved', 'rejected', 'archived'], true)) {
            $query->where('status', $request->get('status'));
        }

        $letters = $query->orderBy('letter_date', 'desc')->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $divisions = Division::orderBy('name')->get();

        return view('admin-pusat.all-letters', compact('letters', 'divisions'));
    }

    /**
     * Display archived letters across all divisions (Arsip).
     */
    public function archives(Request $request): View
    {
        $query = Letter::query()->where('status', 'archived')
            ->with(['letterCode', 'division', 'creator']);

        // Search by letter number or subject
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Filter by type: incoming (masuk) / outgoing (keluar)
        if ($request->filled('type') && in_array($request->get('type'), ['incoming', 'outgoing'], true)) {
            $query->where('type', $request->get('type'));
        }

        // Filter by letter date range
        if ($request->filled('date_from')) {
            $query->where('letter_date', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->where('letter_date', '<=', $request->get('date_to'));
        }

        $archives = $query->orderBy('letter_date', 'desc')->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin-pusat.archives', compact('archives'));
    }

    /**
     * Preview PDF attachment of a letter.
     *
     * @param Letter $letter
     * @return Response
     */
    public function previewPDF(Letter $letter): Response
    {
        // Admin Pusat can access all letters, no division check needed

        // Check if letter has attachment
        if (!$letter->attachment) {
            abort(404, 'Lampiran tidak ditemukan');
        }

        // Get file path
        $filePath = storage_path('app/public/' . $letter->attachment);

        // Check if file exists
        if (!file_exists($filePath)) {
            abort(404, 'File tidak ditemukan');
        }

        // Get file extension
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);

        // Set content type based on extension
        $contentType = match(strtolower($extension)) {
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'application/octet-stream',
        };

        // Return file response for inline display
        return response()->file($filePath, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"'
        ]);
    }
}
