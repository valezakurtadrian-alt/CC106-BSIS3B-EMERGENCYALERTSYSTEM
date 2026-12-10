<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $alerts = Alert::with('sender')
            ->withCount('acknowledgments')
            ->when($statusFilter === 'draft', fn ($q) => $q->whereIn('status', ['draft', 'reviewed']))
            ->when($statusFilter === 'published', fn ($q) => $q->where('status', 'published'))
            ->when($statusFilter === 'closed', fn ($q) => $q->whereIn('status', ['expired', 'cancelled']))
            ->latest()
            ->get();

        return view('sender.alerts.index', compact('alerts', 'statusFilter'));
    }

    public function create()
    {
        return view('sender.alerts.form', ['alert' => new Alert(), 'editing' => false]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'severity' => ['required', Rule::in(['advisory', 'watch', 'warning', 'critical'])],
            'target_area' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        Alert::create($data + [
            'sender_id' => $request->user()->id,
            'status' => 'draft',
        ]);

        return redirect()->route('sender.alerts.index')->with('status', 'Draft alert saved (simulated local alert).');
    }

    public function show(Alert $alert)
    {
        $alert->load(['sender', 'acknowledgments.recipient']);
        return view('sender.alerts.show', compact('alert'));
    }

    public function edit(Alert $alert)
    {
        abort_unless(in_array($alert->status, ['draft', 'reviewed'], true), 403);
        return view('sender.alerts.form', ['alert' => $alert, 'editing' => true]);
    }

    public function update(Request $request, Alert $alert)
    {
        abort_unless(in_array($alert->status, ['draft', 'reviewed'], true), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'severity' => ['required', Rule::in(['advisory', 'watch', 'warning', 'critical'])],
            'target_area' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $alert->update($data);

        return redirect()->route('sender.alerts.index')->with('status', 'Draft alert updated.');
    }

    public function destroy(Alert $alert)
    {
        if ($alert->status !== 'draft' || $alert->acknowledgments()->exists()) {
            return back()->withErrors(['alert' => 'Only unacknowledged draft alerts can be deleted.']);
        }

        $alert->delete();
        return redirect()->route('sender.alerts.index')->with('status', 'Draft alert deleted.');
    }

    public function transition(Request $request, Alert $alert)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['reviewed', 'published', 'expired', 'cancelled'])],
        ]);

        $allowed = [
            'draft' => ['reviewed', 'published', 'cancelled'],
            'reviewed' => ['published', 'cancelled'],
            'published' => ['expired', 'cancelled'],
            'expired' => [],
            'cancelled' => [],
        ];

        DB::transaction(function () use ($alert, $data, $allowed) {
            $locked = Alert::whereKey($alert->id)->lockForUpdate()->firstOrFail();

            if (! in_array($data['status'], $allowed[$locked->status], true)) {
                throw ValidationException::withMessages([
                    'status' => "Cannot transition from {$locked->status} to {$data['status']}.",
                ]);
            }

            $updates = ['status' => $data['status']];
            if ($data['status'] === 'published') {
                $updates['published_at'] = now();
            }

            $locked->update($updates);
        });

        return redirect()->route('sender.alerts.show', $alert)->with('status', "Alert status updated to {$data['status']}.");
    }
}