<?php

namespace App\Http\Controllers;

use App\Models\Acknowledgment;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecipientAlertController extends Controller
{
    public function index(Request $request)
    {
        $alerts = Alert::with(['sender', 'acknowledgments' => function ($query) use ($request) {
            $query->where('recipient_id', $request->user()->id);
        }])
            ->whereIn('status', ['published', 'expired'])
            ->latest('published_at')
            ->get();

        return view('recipient.alerts.index', compact('alerts'));
    }

    public function acknowledge(Request $request, Alert $alert)
    {
        $data = $request->validate([
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($alert, $data, $request) {
            $locked = Alert::whereKey($alert->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'published') {
                throw ValidationException::withMessages([
                    'alert' => 'Only published alerts can be acknowledged.',
                ]);
            }

            $exists = Acknowledgment::where('alert_id', $locked->id)
                ->where('recipient_id', $request->user()->id)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'alert' => 'You have already acknowledged this alert.',
                ]);
            }

            Acknowledgment::create([
                'alert_id' => $locked->id,
                'recipient_id' => $request->user()->id,
                'remarks' => $data['remarks'] ?? null,
                'acknowledged_at' => now(),
            ]);
        });

        return back()->with('status', 'Acknowledgment recorded (simulated local log).');
    }
}