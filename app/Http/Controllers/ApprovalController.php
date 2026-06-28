<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterRequest;
use App\Services\LetterTemplateService;
use App\Services\SignatureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(): View
    {
        $letters = Letter::with(['category', 'user'])
            ->where('status', 'pending_approval')
            ->latest()
            ->paginate(10);

        $requests = LetterRequest::with(['category', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10, ['*'], 'requests_page');

        return view('approvals.index', compact('letters', 'requests'));
    }

    public function show(Letter $letter): View
    {
        $letter->load(['category', 'user']);

        return view('approvals.show', compact('letter'));
    }

    public function approve(Request $request, Letter $letter): RedirectResponse
    {
        $user = auth()->user();

        $content = $letter->content;

        if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
            $content = SignatureService::embedInContent($content, $user->signature_path);
        }

        $letter->update([
            'content' => $content,
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        if ($letter->letterRequest) {
            $letter->letterRequest->update(['status' => 'approved']);
        }

        return redirect()->route('approvals.index')
            ->with('success', 'Surat berhasil disetujui.');
    }

    public function reject(Request $request, Letter $letter): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_note' => 'required|string|min:5',
        ]);

        $letter->update([
            'status' => 'rejected',
            'rejection_note' => $validated['rejection_note'],
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        if ($letter->letterRequest) {
            $letter->letterRequest->update(['status' => 'rejected']);
        }

        return redirect()->route('approvals.index')
            ->with('success', 'Surat ditolak.');
    }

    public function processRequest(LetterRequest $letterRequest): RedirectResponse
    {
        $category = $letterRequest->category;
        $template = $category->template_html ?: LetterTemplateService::defaultTemplate();
        $letterNumber = '422.1/'.str_pad($letterRequest->id, 3, '0', STR_PAD_LEFT).'/UPT SDN.P1/'.now()->format('m').'/'.now()->format('Y');

        $content = LetterTemplateService::applyPlaceholders($template, [
            'letter_number' => $letterNumber,
            'letter_date_formatted' => now()->translatedFormat('d F Y'),
        ]);

        $letter = Letter::create([
            'letter_category_id' => $letterRequest->letter_category_id,
            'user_id' => auth()->id(),
            'letter_number' => $letterNumber,
            'title' => $category->name.' - '.$letterRequest->user->name,
            'letter_date' => now(),
            'content' => $content.'<p><strong>Alasan permintaan:</strong> '.e($letterRequest->reason).'</p>',
            'status' => 'pending_approval',
        ]);

        $letterRequest->update([
            'status' => 'processing',
            'letter_id' => $letter->id,
        ]);

        return redirect()->route('letters.edit', $letter)
            ->with('success', 'Permintaan diproses. Silakan sesuaikan isi surat.');
    }
}
