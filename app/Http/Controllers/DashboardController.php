<?php

namespace App\Http\Controllers;

use App\Models\Acknowledgment;
use App\Models\Alert;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'sender') {
            $stats = [
                'draft_alerts' => Alert::whereIn('status', ['draft', 'reviewed'])->count(),
                'published_alerts' => Alert::where('status', 'published')->count(),
                'expired_cancelled_alerts' => Alert::whereIn('status', ['expired', 'cancelled'])->count(),
                'acknowledgments_count' => Acknowledgment::count(),
            ];

            $draftAlerts = Alert::with('sender')
                ->whereIn('status', ['draft', 'reviewed'])
                ->latest()
                ->take(5)
                ->get();

            $publishedAlerts = Alert::withCount('acknowledgments')
                ->where('status', 'published')
                ->latest('published_at')
                ->take(5)
                ->get();

            $closedAlerts = Alert::whereIn('status', ['expired', 'cancelled'])
                ->latest('updated_at')
                ->take(5)
                ->get();

            return view('dashboard', compact('stats', 'draftAlerts', 'publishedAlerts', 'closedAlerts'));
        }

        $stats = [
            'published_alerts' => Alert::where('status', 'published')->count(),
            'pending_ack' => Alert::where('status', 'published')
                ->whereDoesntHave('acknowledgments', fn ($q) => $q->where('recipient_id', $user->id))
                ->count(),
            'my_acknowledgments' => Acknowledgment::where('recipient_id', $user->id)->count(),
            'expired_alerts' => Alert::where('status', 'expired')->count(),
        ];

        $activeAdvisories = Alert::with(['sender', 'acknowledgments' => fn ($q) => $q->where('recipient_id', $user->id)])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();

        $expiredAdvisories = Alert::where('status', 'expired')
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'activeAdvisories', 'expiredAdvisories'));
    }
}