<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterRequest;
use Illuminate\View\View;

class KepsekViewController extends Controller
{
    public function lettersIndex(): View
    {
        $letters = Letter::with(['category', 'user', 'approver'])
            ->whereNot('status', 'draft')
            ->latest()
            ->paginate(10);

        return view('kepsek.letters.index', compact('letters'));
    }

    public function lettersShow(Letter $letter): View
    {
        abort_if($letter->status === 'draft', 404);

        $letter->load(['category', 'user', 'approver']);

        return view('kepsek.letters.show', compact('letter'));
    }

    public function requestsIndex(): View
    {
        $requests = LetterRequest::with(['category', 'user', 'letter'])
            ->latest()
            ->paginate(10);

        return view('kepsek.requests.index', compact('requests'));
    }

    public function requestsShow(LetterRequest $letterRequest): View
    {
        $letterRequest->load(['category', 'user', 'letter']);

        return view('kepsek.requests.show', ['request' => $letterRequest]);
    }
}
