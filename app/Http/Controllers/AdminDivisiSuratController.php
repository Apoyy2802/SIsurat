<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminDivisiSuratController extends Controller
{
    /**
     * Show form to create new letter.
     *
     * @return View
     */
    public function createLetter(): View
    {
        $user = Auth::user();
        
        // Get letter codes for user's division
        $letterCodes = LetterCode::where('division_id', $user->division_id)
            ->where('is_active', true)
            ->get();

        return view('admin-divisi.create-letter', compact('letterCodes'));
    }

    /**
     * Store new letter.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function storeLetter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'letter_code_id' => 'required|exists:letter_codes,id',
            'subject' => 'required|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'letter_date' => 'required|date',
            'content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
            'signature_type' => 'required|in:qr_code,manual',
            'signer_1_name' => 'required_if:signature_type,manual|nullable|string|max:255',
            'signer_1_position' => 'required_if:signature_type,manual|nullable|string|max:255',
            'signer_2_name' => 'nullable|string|max:255',
            'signer_2_position' => 'nullable|string|max:255',
            'signer_3_name' => 'nullable|string|max:255',
            'signer_3_position' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();

        // Handle file upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        // Determine status based on action
        $status = $request->input('action') === 'draft' ? 'draft' : 'pending';

        // Generate letter number
        $letterCode = LetterCode::findOrFail($validated['letter_code_id']);
        $letterNumber = $this->generateLetterNumber($letterCode);

        // Create letter
        $letter = Letter::create([
            'letter_number' => $letterNumber,
            'letter_code_id' => $validated['letter_code_id'],
            'division_id' => $user->division_id,
            'created_by' => $user->id,
            'type' => 'outgoing',
            'subject' => $validated['subject'],
            'recipient' => $validated['recipient'] ?? null,
            'content' => Letter::htmlToPlainText($validated['content']),
            'letter_date' => $validated['letter_date'],
            'attachment' => $attachmentPath,
            'status' => $status,
            'signature_type' => $validated['signature_type'],
            'signer_1_name' => $validated['signer_1_name'] ?? null,
            'signer_1_position' => $validated['signer_1_position'] ?? null,
            'signer_2_name' => $validated['signer_2_name'] ?? null,
            'signer_2_position' => $validated['signer_2_position'] ?? null,
            'signer_3_name' => $validated['signer_3_name'] ?? null,
            'signer_3_position' => $validated['signer_3_position'] ?? null,
        ]);

        $message = $status === 'draft' 
            ? 'Draft surat berhasil disimpan!' 
            : 'Surat berhasil dikirim untuk pengajuan!';

        return redirect()->route('admin-divisi.dashboard')
            ->with('success', $message);
    }

    /**
     * Generate letter number based on letter code format.
     *
     * @param LetterCode $letterCode
     * @return string
     */
    private function generateLetterNumber(LetterCode $letterCode): string
    {
        // Increment last number
        $letterCode->increment('last_number');
        $letterCode->refresh();

        // Format: {code}/{number}/{month}/{year}
        // Example: SK/001/09/2026
        $month = date('m');
        $year = date('Y');
        $number = str_pad($letterCode->last_number, 3, '0', STR_PAD_LEFT);

        return "{$letterCode->code}/{$number}/{$month}/{$year}";
    }

    /**
     * Display incoming letters.
     *
     * @param Request $request
     * @return View
     */
    public function incomingLetters(Request $request): View
    {
        $user = Auth::user();
        
        // Query incoming letters for user's division
        $query = Letter::where('type', 'incoming')
            ->where('division_id', $user->division_id)
            ->with(['letterCode', 'creator', 'division']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('sender', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->where('letter_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->where('letter_date', '<=', $request->date_to);
        }

        $letters = $query->orderBy('letter_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin-divisi.incoming-letters', compact('letters'));
    }

    /**
     * Show letter detail.
     *
     * @param Letter $letter
     * @return View
     */
    public function showLetter(Letter $letter): View
    {
        $user = Auth::user();
        
        // Check if user can access this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        $letter->load(['letterCode', 'creator', 'division', 'approvals.user']);

        return view('admin-divisi.show-letter', compact('letter'));
    }

    /**
     * Display outgoing letters.
     *
     * @param Request $request
     * @return View
     */
    public function outgoingLetters(Request $request): View
    {
        $user = Auth::user();
        
        // Query outgoing letters for user's division
        $query = Letter::where('type', 'outgoing')
            ->where('division_id', $user->division_id)
            ->with(['letterCode', 'creator', 'division']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('recipient', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->where('letter_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->where('letter_date', '<=', $request->date_to);
        }

        $letters = $query->orderBy('letter_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin-divisi.outgoing-letters', compact('letters'));
    }

    /**
     * Show edit letter form.
     *
     * @param Letter $letter
     * @return View
     */
    public function editLetter(Letter $letter): View
    {
        $user = Auth::user();
        
        // Check if user can edit this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Only allow editing draft letters
        if ($letter->status !== 'draft') {
            return redirect()->route('admin-divisi.surat.keluar')
                ->with('error', 'Hanya surat dengan status draft yang dapat diedit!');
        }

        $letterCodes = LetterCode::where('division_id', $user->division_id)
            ->where('is_active', true)
            ->get();

        return view('admin-divisi.edit-letter', compact('letter', 'letterCodes'));
    }

    /**
     * Update letter.
     *
     * @param Request $request
     * @param Letter $letter
     * @return RedirectResponse
     */
    public function updateLetter(Request $request, Letter $letter): RedirectResponse
    {
        $user = Auth::user();
        
        // Check if user can update this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Only allow updating draft letters
        if ($letter->status !== 'draft') {
            return redirect()->route('admin-divisi.surat.keluar')
                ->with('error', 'Hanya surat dengan status draft yang dapat diedit!');
        }

        $validated = $request->validate([
            'letter_code_id' => 'required|exists:letter_codes,id',
            'subject' => 'required|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'letter_date' => 'required|date',
            'content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
            'signature_type' => 'required|in:qr_code,manual',
            'signer_1_name' => 'required_if:signature_type,manual|nullable|string|max:255',
            'signer_1_position' => 'required_if:signature_type,manual|nullable|string|max:255',
            'signer_2_name' => 'nullable|string|max:255',
            'signer_2_position' => 'nullable|string|max:255',
            'signer_3_name' => 'nullable|string|max:255',
            'signer_3_position' => 'nullable|string|max:255',
        ]);

        // Handle file upload
        if ($request->hasFile('attachment')) {
            // Delete old attachment
            if ($letter->attachment) {
                Storage::disk('public')->delete($letter->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        // Determine status based on action
        $status = $request->input('action') === 'draft' ? 'draft' : 'pending';
        $validated['status'] = $status;

        // Update letter number if letter_code_id changed
        if ($letter->letter_code_id != $validated['letter_code_id']) {
            $letterCode = LetterCode::findOrFail($validated['letter_code_id']);
            $validated['letter_number'] = $this->generateLetterNumber($letterCode);
        }

        // Simpan isi surat sebagai teks biasa (tanpa tag HTML dari editor)
        $validated['content'] = Letter::htmlToPlainText($validated['content']);

        $letter->update($validated);

        $message = $status === 'draft' 
            ? 'Draft surat berhasil diperbarui!' 
            : 'Surat berhasil dikirim untuk pengajuan!';

        return redirect()->route('admin-divisi.surat.keluar')
            ->with('success', $message);
    }

    /**
     * Delete letter.
     *
     * @param Letter $letter
     * @return RedirectResponse
     */
    public function deleteLetter(Letter $letter): RedirectResponse
    {
        $user = Auth::user();
        
        // Check if user can delete this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Only allow deleting draft letters
        if ($letter->status !== 'draft') {
            return redirect()->route('admin-divisi.surat.keluar')
                ->with('error', 'Hanya surat dengan status draft yang dapat dihapus!');
        }

        // Delete attachment if exists
        if ($letter->attachment) {
            Storage::disk('public')->delete($letter->attachment);
        }

        $letter->delete();

        return redirect()->route('admin-divisi.surat.keluar')
            ->with('success', 'Surat berhasil dihapus!');
    }

    /**
     * Display submission page (list of draft letters).
     *
     * @return View
     */
    public function submissionLetters(): View
    {
        $user = Auth::user();
        
        // Get draft letters that can be submitted
        $draftLetters = Letter::where('division_id', $user->division_id)
            ->where('type', 'outgoing')
            ->where('status', 'draft')
            ->with(['letterCode', 'creator'])
            ->orderBy('letter_date', 'desc')
            ->paginate(10);

        return view('admin-divisi.submission-letters', compact('draftLetters'));
    }

    /**
     * Show submission review page.
     *
     * @param Letter $letter
     * @return View
     */
    public function reviewSubmission(Letter $letter): View
    {
        $user = Auth::user();
        
        // Check if user can access this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Only draft letters can be submitted
        if ($letter->status !== 'draft') {
            return redirect()->route('admin-divisi.pengajuan')
                ->with('error', 'Hanya surat draft yang dapat diajukan!');
        }

        $letter->load(['letterCode', 'creator', 'division']);

        return view('admin-divisi.review-submission', compact('letter'));
    }

    /**
     * Submit letter for approval.
     *
     * @param Letter $letter
     * @return RedirectResponse
     */
    public function submitForApproval(Letter $letter): RedirectResponse
    {
        $user = Auth::user();
        
        // Check if user can submit this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // Only draft letters can be submitted
        if ($letter->status !== 'draft') {
            return redirect()->route('admin-divisi.pengajuan')
                ->with('error', 'Hanya surat draft yang dapat diajukan!');
        }

        // Update status to pending
        $letter->update(['status' => 'pending']);

        return redirect()->route('admin-divisi.pengajuan')
            ->with('success', 'Surat berhasil diajukan untuk persetujuan!');
    }

    /**
     * Display archives.
     *
     * @param Request $request
     * @return View
     */
    public function archives(Request $request): View
    {
        $user = Auth::user();
        
        // Query archived letters for user's division
        $query = Letter::where('division_id', $user->division_id)
            ->where('status', 'archived')
            ->with(['letterCode', 'creator', 'division']);

        // Filter by type
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->where('letter_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->where('letter_date', '<=', $request->date_to);
        }

        $archives = $query->orderBy('letter_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin-divisi.archives', compact('archives'));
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
        
        // Check if user can access this letter
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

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

    /**
     * Print letter as PDF (from saved letter data).
     * - QR Code signature: hanya bisa jika status = approved
     * - Manual signature: bisa langsung tanpa persetujuan
     *
     * @param Letter $letter
     * @return Response
     */
    public function printLetter(Letter $letter): Response
    {
        $user = Auth::user();

        // Hanya bisa print surat dari divisi sendiri
        if ($letter->division_id !== $user->division_id) {
            abort(403, 'Unauthorized access');
        }

        // QR Code: wajib sudah disetujui
        if ($letter->signature_type === 'qr_code' && $letter->status !== 'approved') {
            abort(403, 'Surat dengan tanda tangan QR Code hanya dapat dicetak setelah disetujui.');
        }

        // Hitung jumlah penanda tangan
        $signerCount = 0;
        if ($letter->signature_type === 'manual') {
            if (!empty($letter->signer_1_name)) $signerCount++;
            if (!empty($letter->signer_2_name)) $signerCount++;
            if (!empty($letter->signer_3_name)) $signerCount++;
        }

        // Buat QR code URL untuk verifikasi (hanya untuk tipe qr_code)
        $verifyUrl = route('letter.verify', $letter->id);

        $data = [
            'letter_number'   => $letter->letter_number,
            'letter_code'     => $letter->letterCode->name,
            'subject'         => $letter->subject,
            'recipient'       => $letter->recipient ?? '-',
            'letter_date'     => \Carbon\Carbon::parse($letter->letter_date)->locale('id')->isoFormat('D MMMM YYYY'),
            'content'         => $letter->content,
            'division'        => $letter->division->name,
            'division_code'   => $letter->division->code ?? '',
            'created_by'      => $letter->creator->name,
            'is_preview'      => false,
            'signature_type'  => $letter->signature_type ?? 'manual',
            'signer_count'    => $signerCount,
            'signer_1_name'   => $letter->signer_1_name,
            'signer_1_position' => $letter->signer_1_position,
            'signer_2_name'   => $letter->signer_2_name,
            'signer_2_position' => $letter->signer_2_position,
            'signer_3_name'   => $letter->signer_3_name,
            'signer_3_position' => $letter->signer_3_position,
            'verify_url'      => $verifyUrl,
        ];

        $pdf = Pdf::loadView('pdf.letter-print', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'surat-' . str_replace('/', '-', $letter->letter_number) . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Generate PDF preview from form data (before saving).
     *
     * @param Request $request
     * @return Response
     */
    public function previewLetterPDF(Request $request)
    {
        $user = Auth::user();
        
        // Validate form data
        $validated = $request->validate([
            'letter_code_id' => 'required|exists:letter_codes,id',
            'subject' => 'required|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'letter_date' => 'required|date',
            'content' => 'required|string',
            'signature_type' => 'required|in:qr_code,manual',
            'signer_1_name' => 'required_if:signature_type,manual|nullable|string|max:255',
            'signer_1_position' => 'required_if:signature_type,manual|nullable|string|max:255',
            'signer_2_name' => 'nullable|string|max:255',
            'signer_2_position' => 'nullable|string|max:255',
            'signer_3_name' => 'nullable|string|max:255',
            'signer_3_position' => 'nullable|string|max:255',
        ]);

        // Get letter code
        $letterCode = LetterCode::findOrFail($validated['letter_code_id']);
        
        // Generate temporary letter number for preview
        $month = date('m');
        $year = date('Y');
        $number = str_pad($letterCode->last_number + 1, 3, '0', STR_PAD_LEFT);
        $letterNumber = "{$letterCode->code}/{$number}/{$month}/{$year}";

        // Count actual signers
        $signerCount = 0;
        if ($validated['signature_type'] === 'manual') {
            if (!empty($validated['signer_1_name'])) $signerCount++;
            if (!empty($validated['signer_2_name'])) $signerCount++;
            if (!empty($validated['signer_3_name'])) $signerCount++;
        }

        // Prepare data for PDF
        $data = [
            'letter_number' => $letterNumber,
            'letter_code' => $letterCode->name,
            'subject' => $validated['subject'],
            'recipient' => $validated['recipient'] ?? '-',
            'letter_date' => \Carbon\Carbon::parse($validated['letter_date'])->locale('id')->isoFormat('D MMMM YYYY'),
            'content' => $validated['content'],
            'division' => $user->division->name,
            'division_code' => $user->division->code,
            'created_by' => $user->name,
            'is_preview' => true,
            'signature_type' => $validated['signature_type'],
            'signer_count' => $signerCount,
            'signer_1_name' => $validated['signer_1_name'] ?? null,
            'signer_1_position' => $validated['signer_1_position'] ?? null,
            'signer_2_name' => $validated['signer_2_name'] ?? null,
            'signer_2_position' => $validated['signer_2_position'] ?? null,
            'signer_3_name' => $validated['signer_3_name'] ?? null,
            'signer_3_position' => $validated['signer_3_position'] ?? null,
        ];

        // Generate PDF
        $pdf = Pdf::loadView('pdf.letter-preview', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Return PDF for inline viewing
        return $pdf->stream('preview-surat.pdf');
    }
}
