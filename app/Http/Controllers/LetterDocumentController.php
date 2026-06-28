<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Services\LetterDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LetterDocumentController extends Controller
{
    public function downloadApproved(Letter $letter): Response|RedirectResponse
    {
        if ($letter->status !== 'approved') {
            abort(403, 'Surat belum disetujui.');
        }

        if (! $this->canDownloadApproved($letter)) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh surat ini.');
        }

        $letter->load(['category', 'user', 'approver']);
        $filename = LetterDocumentService::downloadFilename($letter).'.pdf';

        return LetterDocumentService::generateApprovedPdf($letter)->download($filename);
    }

    public function printApproved(Letter $letter): Response|RedirectResponse
    {
        if ($letter->status !== 'approved') {
            abort(403, 'Surat belum disetujui.');
        }

        if (! $this->canDownloadApproved($letter)) {
            abort(403, 'Anda tidak memiliki akses untuk melihat surat ini.');
        }

        $letter->load(['category', 'user', 'approver']);
        $filename = LetterDocumentService::downloadFilename($letter).'.pdf';

        return LetterDocumentService::generateApprovedPdf($letter)->stream($filename);
    }

    public function uploadStamped(Request $request, Letter $letter): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        abort_unless($letter->status === 'approved', 403, 'Hanya surat yang sudah disetujui yang dapat diunggah cap basah.');

        $validated = $request->validate([
            'stamped_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($letter->stamped_file_path) {
            Storage::disk('public')->delete($letter->stamped_file_path);
        }

        $path = $validated['stamped_file']->store('letters/stamped', 'public');

        $letter->update([
            'stamped_file_path' => $path,
            'stamped_at' => now(),
        ]);

        return back()->with('success', 'Surat cap basah berhasil diunggah. Pemohon sekarang dapat mengunduhnya.');
    }

    public function downloadStamped(Letter $letter): StreamedResponse|RedirectResponse
    {
        if (! $letter->stamped_file_path || ! Storage::disk('public')->exists($letter->stamped_file_path)) {
            return back()->withErrors(['error' => 'Surat cap basah belum tersedia.']);
        }

        if (! $this->canDownloadStamped($letter)) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh surat cap basah ini.');
        }

        $extension = pathinfo($letter->stamped_file_path, PATHINFO_EXTENSION);
        $filename = LetterDocumentService::downloadFilename($letter, 'cap-basah').'.'.$extension;

        return Storage::disk('public')->download($letter->stamped_file_path, $filename);
    }

    private function canDownloadApproved(Letter $letter): bool
    {
        $user = auth()->user();

        return $user->isAdmin() || $user->isKepalaSekolah();
    }

    private function canDownloadStamped(Letter $letter): bool
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return true;
        }

        $letter->loadMissing('letterRequest');

        return $letter->letterRequest
            && $letter->letterRequest->user_id === $user->id
            && in_array($user->role, ['guru', 'orang_tua'], true);
    }
}
