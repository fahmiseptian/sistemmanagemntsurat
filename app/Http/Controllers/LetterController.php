<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterCategory;
use App\Models\LetterRequest;
use App\Services\LetterTemplateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterController extends Controller
{
    public function index(): View
    {
        $letters = Letter::with(['category', 'user'])
            ->latest()
            ->paginate(10);

        $pendingRequests = LetterRequest::with(['category', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('letters.index', compact('letters', 'pendingRequests'));
    }

    public function create(): View
    {
        $categories = LetterCategory::orderBy('name')->get();

        return view('letters.create-step1', compact('categories'));
    }

    public function storeStep1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'letter_category_id' => 'required|exists:letter_categories,id',
            'letter_number' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
        ]);

        $request->session()->put('letter_draft', $validated);

        return redirect()->route('letters.create.step2');
    }

    public function createStep2(Request $request): View|RedirectResponse
    {
        $draft = $request->session()->get('letter_draft');

        if (! $draft) {
            return redirect()->route('letters.create');
        }

        $category = LetterCategory::findOrFail($draft['letter_category_id']);
        $template = $category->template_html ?: LetterTemplateService::defaultTemplate($draft['letter_number']);
        $content = LetterTemplateService::applyPlaceholders($template, [
            'letter_number' => $draft['letter_number'],
            'letter_date_formatted' => now()->translatedFormat('d F Y'),
        ]);

        return view('letters.create-step2', [
            'draft' => $draft,
            'category' => $category,
            'content' => $content,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $draft = $request->session()->get('letter_draft');

        if (! $draft) {
            return redirect()->route('letters.create');
        }

        $validated = $request->validate([
            'letter_date' => 'required|date',
            'content' => 'required|string',
        ]);

        Letter::create([
            'letter_category_id' => $draft['letter_category_id'],
            'user_id' => auth()->id(),
            'letter_number' => $draft['letter_number'],
            'title' => $draft['title'] ?? null,
            'letter_date' => $validated['letter_date'],
            'content' => $validated['content'],
            'status' => 'pending_approval',
        ]);

        $request->session()->forget('letter_draft');

        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil disimpan dan menunggu persetujuan.');
    }

    public function show(Letter $letter): View
    {
        $letter->load(['category', 'user', 'approver']);

        return view('letters.show', compact('letter'));
    }

    public function edit(Letter $letter): View
    {
        $letter->load('category');

        return view('letters.edit', compact('letter'));
    }

    public function update(Request $request, Letter $letter): RedirectResponse
    {
        $validated = $request->validate([
            'letter_date' => 'required|date',
            'content' => 'required|string',
            'status' => 'nullable|in:draft,pending_approval',
        ]);

        $letter->update([
            'letter_date' => $validated['letter_date'],
            'content' => $validated['content'],
            'status' => $validated['status'] ?? 'pending_approval',
        ]);

        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Letter $letter): RedirectResponse
    {
        $letter->delete();

        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil dihapus.');
    }
}
