<?php

namespace App\Http\Controllers;

use App\Models\LetterCategory;
use App\Models\LetterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterRequestController extends Controller
{
    public function index(): View
    {
        $requests = LetterRequest::with(['category', 'letter'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('requests.index', compact('requests'));
    }

    public function create(): View
    {
        $categories = LetterCategory::orderBy('name')->get();

        return view('requests.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'letter_category_id' => 'required|exists:letter_categories,id',
            'reason' => 'required|string|min:10',
        ]);

        LetterRequest::create([
            'user_id' => auth()->id(),
            'letter_category_id' => $validated['letter_category_id'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('requests.index')
            ->with('success', 'Permintaan surat berhasil dikirim.');
    }

    public function show(LetterRequest $request): View
    {
        abort_unless($request->user_id === auth()->id(), 403);

        $request->load(['category', 'letter']);

        return view('requests.show', compact('request'));
    }
}
