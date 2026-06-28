<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterCategory;
use App\Models\LetterRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = match ($user->role) {
            'admin' => [
                'total_letters' => Letter::count(),
                'total_categories' => LetterCategory::count(),
                'pending_requests' => LetterRequest::where('status', 'pending')->count(),
                'pending_approval' => Letter::where('status', 'pending_approval')->count(),
            ],
            'kepala_sekolah' => [
                'total_letters' => Letter::whereNot('status', 'draft')->count(),
                'approved' => Letter::where('status', 'approved')->count(),
                'pending_approval' => Letter::where('status', 'pending_approval')->count(),
                'rejected' => Letter::where('status', 'rejected')->count(),
            ],
            default => [
                'my_requests' => LetterRequest::where('user_id', $user->id)->count(),
                'pending' => LetterRequest::where('user_id', $user->id)->where('status', 'pending')->count(),
                'approved' => LetterRequest::where('user_id', $user->id)->where('status', 'approved')->count(),
            ],
        };

        $periodLetters = null;
        $periodApproved = null;

        if ($user->isKepalaSekolah()) {
            $outgoingQuery = Letter::whereNot('status', 'draft');
            $approvedQuery = Letter::where('status', 'approved');

            $periodLetters = [
                'today' => (clone $outgoingQuery)->whereDate('letter_date', today())->count(),
                'week' => (clone $outgoingQuery)->whereBetween('letter_date', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'year' => (clone $outgoingQuery)->whereYear('letter_date', now()->year)->count(),
            ];

            $periodApproved = [
                'today' => (clone $approvedQuery)->whereDate('approved_at', today())->count(),
                'week' => (clone $approvedQuery)->whereBetween('approved_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'year' => (clone $approvedQuery)->whereYear('approved_at', now()->year)->count(),
            ];
        }

        return view('dashboard', compact('stats', 'periodLetters', 'periodApproved'));
    }
}
